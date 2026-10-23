<?php

namespace App\Http\Controllers\Enumerator;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\QuestionnaireResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'enumerator', 403);

        $events = $request->user()->enumeratorEvents()
            ->with(['questionnaires' => fn ($query) => $query->where('status', 'published')])
            ->withCount(['attendances', 'questionnaires'])
            ->orderBy('event_date')
            ->get();
        $eventIds = $events->pluck('id');
        $attendanceCount = Attendance::whereIn('event_id', $eventIds)->where('marked_by', $request->user()->id)->count();
        $questionnaireIds = $events->flatMap(fn (Event $event) => $event->questionnaires->pluck('id'));
        $questionnaireCount = QuestionnaireResponse::whereIn('questionnaire_id', $questionnaireIds)
            ->where('submitted_by', $request->user()->id)->count();

        $stats = [
            'assigned_events' => $events->count(),
            'upcoming_events' => $events->where('event_date', '>=', today())->count(),
            'attendance' => $attendanceCount,
            'questionnaires' => $questionnaireCount,
        ];

        $todayEvents = $events->filter(fn (Event $event) => $event->event_date?->isToday())->values();

        return view('enumerator.dashboard', compact('events', 'todayEvents', 'stats'));
    }

    public function submissions(Request $request): View
    {
        abort_unless($request->user()->role === 'enumerator', 403);

        $events = $request->user()->enumeratorEvents()->with('questionnaires')->get();
        $eventIds = $events->pluck('id');
        $questionnaireIds = $events->flatMap(fn (Event $event) => $event->questionnaires->pluck('id'));
        $questionnaireResponses = QuestionnaireResponse::with(['questionnaire.event', 'child'])
            ->whereIn('questionnaire_id', $questionnaireIds)
            ->where('submitted_by', $request->user()->id)
            ->latest('submitted_at')->get();
        $attendances = Attendance::with(['event', 'child'])
            ->whereIn('event_id', $eventIds)
            ->where('marked_by', $request->user()->id)
            ->latest('attendance_time')->get();

        $stats = [
            'questionnaires' => $questionnaireResponses->count(),
            'attendance' => $attendances->count(),
            'present' => $attendances->where('status', 'present')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
            'events' => $attendances->pluck('event_id')->merge($questionnaireResponses->map(fn ($response) => $response->questionnaire?->event_id))->filter()->unique()->count(),
        ];

        return view('enumerator.submissions', compact('events', 'questionnaireResponses', 'attendances', 'stats'));
    }
}
