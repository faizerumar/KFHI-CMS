<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\QuestionnaireResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $query = QuestionnaireResponse::with('questionnaire.event')
            ->withCount('answers')
            ->whereNotNull('enumerator_invite_id');

        if ($request->filled('event_id')) {
            $query->whereHas('questionnaire', fn ($q) => $q->where('event_id', $request->event_id));
        }

        if ($request->filled('search')) {
            $query->where('enumerator_name', 'like', '%' . $request->search . '%');
        }

        $submissions = $query->latest('submitted_at')->paginate(20)->withQueryString();
        $events = Event::orderBy('title')->get();

        return view('admin.submissions.index', compact('submissions', 'events'));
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
}