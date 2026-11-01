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
use Illuminate\View\View;

class InviteController extends Controller
{
    public function show(string $token): View
    {
        $invite = $this->findInvite($token);
        abort_unless($invite, 404);

        $questionnaire = $this->findQuestionnaire($invite);
        abort_unless($questionnaire, 404, 'No published questionnaire for this event yet.');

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
            $rules['question_' . $question->id] = $question->is_required ? ['required'] : ['nullable'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $questionnaire, $invite) {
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
                $answer = $validated['question_' . $question->id] ?? null;

                $response->answers()->create([
                    'question_id' => $question->id,
                    'answer_text' => is_array($answer) ? null : $answer,
                    'answer_json' => is_array($answer) ? $answer : null,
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