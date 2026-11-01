<?php

namespace App\Http\Controllers\Enumerator;

use App\Http\Controllers\Controller;
use App\Models\EnumeratorInvite;
use App\Models\Questionnaire;
use App\Models\QuestionnaireResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InviteController extends Controller
{
    public function show(string $token): View
    {
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        $questionnaire = $this->findQuestionnaire($invite);

        if (! $questionnaire) {
            return view('enumerator.unavailable', compact('invite'));
        }

        $questionnaire->load(['event', 'questions.options']);

        return view('enumerator.form', compact('invite', 'questionnaire', 'token'));
    }

    public function submit(Request $request, string $token): RedirectResponse
    {
        // Re-checked on every POST: expired or revoked links stop working immediately.
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        $questionnaire = $this->findQuestionnaire($invite);
        abort_unless($questionnaire, 404);
        $questionnaire->load('questions');

        $rules = [
            'enumerator_name'  => ['required', 'string', 'max:255'],
            'enumerator_phone' => ['nullable', 'string', 'max:30'],
        ];

        foreach ($questionnaire->questions as $question) {
            $name = 'question_' . $question->id;
            $kind = $question->settings['kind'] ?? null;
            $presence = $question->is_required ? 'required' : 'nullable';

            if ($kind === 'photo') {
                $rules[$name] = [$presence, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
            } elseif ($kind === 'repeater') {
                $rules[$name] = [$presence, 'array', 'max:30'];
                foreach ($question->settings['fields'] ?? [] as $field) {
                    $rules[$name . '.*.' . $field['key']] = $this->fieldRules($field);
                }
            } else {
                $rules[$name] = [$presence];
            }
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($request, $validated, $questionnaire, $invite) {
            $response = QuestionnaireResponse::create([
                'questionnaire_id'     => $questionnaire->id,
                'child_id'             => null,
                'submitted_by'         => null,
                'enumerator_name'      => $validated['enumerator_name'],
                'enumerator_phone'     => $validated['enumerator_phone'] ?? null,
                'enumerator_invite_id' => $invite->id,
                'submitted_at'         => now(),
                'response_uuid'        => (string) Str::uuid(),
            ]);

            foreach ($questionnaire->questions as $question) {
                $name = 'question_' . $question->id;
                $kind = $question->settings['kind'] ?? null;
                $text = null;
                $json = null;

                if ($kind === 'photo') {
                    $text = $this->storeFile($request->file($name));
                } elseif ($kind === 'repeater') {
                    $rows = $this->collectRows($request, $name, $question->settings['fields'] ?? []);
                    $json = $rows ?: null;
                } else {
                    $answer = $validated[$name] ?? null;
                    if (is_array($answer)) {
                        $json = $answer;
                    } else {
                        $text = $answer;
                    }
                }

                $response->answers()->create([
                    'question_id' => $question->id,
                    'answer_text' => $text,
                    'answer_json' => $json,
                ]);
            }
        });

        // Remember the name so "Submit another" doesn't need retyping.
        $request->session()->put('enumerator_name', $validated['enumerator_name']);
        $request->session()->put('enumerator_phone', $validated['enumerator_phone'] ?? '');

        return redirect()->route('enumerator.invite.thanks', $token);
    }

    public function thanks(string $token): View
    {
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        return view('enumerator.thanks', compact('invite', 'token'));
    }

    private function fieldRules(array $field): array
    {
        return match ($field['type'] ?? 'text') {
            'date'   => ['nullable', 'date'],
            'number' => ['nullable', 'numeric'],
            'file'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'select' => ['nullable', Rule::in($field['options'] ?? [])],
            default  => ['nullable', 'string', 'max:255'],
        };
    }

    /** Keep only the defined fields of each row, store uploaded files, drop empty rows. */
    private function collectRows(Request $request, string $name, array $fields): array
    {
        $input = (array) $request->input($name, []);
        $files = (array) ($request->file($name) ?? []);
        $indexes = array_unique(array_merge(array_keys($input), array_keys($files)));
        $rows = [];

        foreach ($indexes as $i) {
            $row = [];
            $hasValue = false;

            foreach ($fields as $field) {
                $key = $field['key'];

                if (($field['type'] ?? 'text') === 'file') {
                    $value = $this->storeFile($request->file("{$name}.{$i}.{$key}"));
                } else {
                    $value = is_array($input[$i] ?? null) ? ($input[$i][$key] ?? null) : null;
                }

                if ($value !== null && $value !== '') {
                    $hasValue = true;
                }
                $row[$key] = $value;
            }

            if ($hasValue) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    private function storeFile($file): ?string
    {
        return $file && $file->isValid()
            ? $file->store('enumerator-uploads/' . now()->format('Y/m'), 'public')
            : null;
    }

    private function findQuestionnaire(EnumeratorInvite $invite): ?Questionnaire
    {
        return Questionnaire::where('event_id', $invite->event_id)
            ->where('status', 'published')
            ->oldest()
            ->first();
    }

    private function findInvite(string $token): ?EnumeratorInvite
    {
        return EnumeratorInvite::with(['event', 'creator'])
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('revoked_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();
    }
}