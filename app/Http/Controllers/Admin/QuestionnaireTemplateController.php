<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Question;
use App\Models\Questionnaire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QuestionnaireTemplateController extends Controller
{
    /**
     * Create a questionnaire for an event, either blank or filled from a template
     * defined in config/questionnaire_templates.php.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        abort_unless($request->user()->role === 'admin', 403);

        $templates = config('questionnaire_templates', []);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:draft,published'],
            'template'    => ['nullable', Rule::in(array_keys($templates))],
        ]);

        $template = $validated['template'] ?? null;

        $questionnaire = DB::transaction(function () use ($validated, $event, $templates, $template) {
            $questionnaire = Questionnaire::create([
                'event_id'    => $event->id,
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? ($template ? $templates[$template]['description'] : null),
                'status'      => $validated['status'],
                'created_by'  => auth()->id(),
            ]);

            if ($template) {
                $order = 0;

                foreach ($templates[$template]['sections'] as $sectionName => $questions) {
                    foreach ($questions as $item) {
                        $question = Question::create([
                            'questionnaire_id' => $questionnaire->id,
                            'question_text'    => $item['label'],
                            'question_type'    => $item['type'],
                            'is_required'      => $item['required'] ?? false,
                            'sort_order'       => $order++,
                            'settings'         => array_merge(['section' => $sectionName, 'key' => $item['key']], $item['settings'] ?? []),
                        ]);

                        foreach (($item['options'] ?? []) as $i => $label) {
                            $question->options()->create([
                                'option_label' => $label,
                                'option_value' => $label,
                                'sort_order'   => $i,
                            ]);
                        }
                    }
                }
            }

            return $questionnaire;
        });

        return redirect()
            ->route('events.questionnaires.show', [$event, $questionnaire])
            ->with('success', $template ? 'Questionnaire created from template.' : 'Questionnaire created.');
    }
}