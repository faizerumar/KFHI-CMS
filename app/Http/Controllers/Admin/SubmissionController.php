<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Question;
use App\Models\QuestionnaireAnswer;
use App\Models\QuestionnaireResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $submissions = $this->filtered($request)
            ->with('questionnaire.event')
            ->withCount('answers')
            ->latest('submitted_at')
            ->paginate(20)
            ->withQueryString();

        $events = Event::orderBy('title')->get();

        return view('admin.submissions.index', compact('submissions', 'events'));
    }

    /** All (filtered) submissions: one row per submission, one numbered column per question. */
    public function export(Request $request): StreamedResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $query = $this->filtered($request);

        $questionnaireIds = (clone $query)->distinct()->pluck('questionnaire_id');
        $questions = Question::whereIn('questionnaire_id', $questionnaireIds)
            ->orderBy('questionnaire_id')
            ->orderBy('sort_order')
            ->get()
            ->values();

        $filename = 'enumerator-submissions-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($query, $questions) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads the characters correctly

            $this->writeRow($out, array_merge(
                ['Submission ID', 'Submitted At', 'Enumerator', 'Phone', 'Event', 'Questionnaire'],
                $questions->map(fn ($q, $i) => ($i + 1) . '. ' . $q->question_text)->all()
            ));

            $query->with(['questionnaire.event', 'answers'])->chunkById(200, function ($responses) use ($out, $questions) {
                foreach ($responses as $response) {
                    $answers = $response->answers->keyBy('question_id');

                    $row = [
                        $response->id,
                        $response->submitted_at?->format('Y-m-d H:i'),
                        $response->enumerator_name,
                        $response->enumerator_phone,
                        $response->questionnaire?->event?->title,
                        $response->questionnaire?->title,
                    ];

                    foreach ($questions as $question) {
                        $row[] = $this->cell($answers->get($question->id), $question);
                    }

                    $this->writeRow($out, $row);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** One submission: details on top, then a numbered No. / Section / Question / Answer table. */
    public function exportOne(QuestionnaireResponse $submission): StreamedResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $submission->load(['questionnaire.event', 'answers.question']);

        $answers = $submission->answers
            ->sortBy(fn ($a) => $a->question?->sort_order ?? 0)
            ->values();

        $filename = 'submission-' . $submission->id . '-' . Str::slug($submission->enumerator_name ?: 'enumerator') . '.csv';

        return response()->streamDownload(function () use ($submission, $answers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $this->writeRow($out, ['Enumerator', $submission->enumerator_name]);
            $this->writeRow($out, ['Phone', $submission->enumerator_phone]);
            $this->writeRow($out, ['Event', $submission->questionnaire?->event?->title]);
            $this->writeRow($out, ['Questionnaire', $submission->questionnaire?->title]);
            $this->writeRow($out, ['Submitted', $submission->submitted_at?->format('Y-m-d H:i')]);
            fwrite($out, "\n");

            $this->writeRow($out, ['No.', 'Section', 'Question', 'Answer']);

            foreach ($answers as $i => $answer) {
                $question = $answer->question;

                $this->writeRow($out, [
                    $i + 1,
                    $question?->settings['section'] ?? '',
                    $question?->question_text ?? 'Question removed',
                    $question ? $this->cell($answer, $question) : (string) $answer->answer_text,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show(QuestionnaireResponse $submission): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $submission->load(['questionnaire.event', 'answers.question']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function destroy(QuestionnaireResponse $submission): RedirectResponse
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $submission->answers()->delete();
        $submission->delete();

        return redirect()->route('admin.submissions.index')->with('success', 'Submission deleted.');
    }

    /** Shared by the list and the export, so both respect the same filters. */
    private function filtered(Request $request)
    {
        $query = QuestionnaireResponse::query()->whereNotNull('enumerator_invite_id');

        if ($request->filled('event_id')) {
            $query->whereHas('questionnaire', fn ($q) => $q->where('event_id', $request->event_id));
        }

        if ($request->filled('search')) {
            $query->where('enumerator_name', 'like', '%' . $request->search . '%');
        }

        return $query;
    }

    private function cell(?QuestionnaireAnswer $answer, Question $question): string
    {
        if (! $answer) {
            return '';
        }

        $kind = $question->settings['kind'] ?? null;

        if ($kind === 'photo') {
            return $answer->answer_text ? asset('storage/' . $answer->answer_text) : '';
        }

        if ($kind === 'repeater') {
            $fields = $question->settings['fields'] ?? [];

            return collect($answer->answer_json ?? [])->map(function ($row) use ($fields) {
                return collect($fields)->map(function ($field) use ($row) {
                    $value = $row[$field['key']] ?? '';
                    if ($value !== '' && ($field['type'] ?? '') === 'file') {
                        $value = asset('storage/' . $value);
                    }

                    return $field['label'] . ': ' . $value;
                })->implode(', ');
            })->implode(' | ');
        }

        if (is_array($answer->answer_json)) {
            return implode('; ', array_filter($answer->answer_json, 'is_scalar'));
        }

        return (string) $answer->answer_text;
    }

    private function writeRow($out, array $row): void
    {
        fputcsv($out, array_map([$this, 'safe'], $row), ',', '"', '\\');
    }

    /** Stop Excel from running text such as "=1+1" as a formula. */
    private function safe($value): string
    {
        $value = (string) $value;

        if ($value === '') {
            return '';
        }

        $risky = preg_match('/^[=@\t\r]/', $value)
            || (preg_match('/^[+\-]/', $value) && ! preg_match('/^[+\-][\d\s().\-]+$/', $value));

        return $risky ? "'" . $value : $value;
    }
}