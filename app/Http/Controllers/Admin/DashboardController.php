<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Child;
use App\Models\Event;
use App\Models\FollowUp;
use App\Models\User;
use App\Models\QuestionnaireResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with real-time statistics and summaries.
     */
    public function index()
    {
        $today = Carbon::today();

        // High-level statistics
        $totalChildren = Child::count();
        $totalUsers = User::count();
        $totalEvents = Event::count();
        $todayAttendance = Attendance::whereDate('attendance_time', $today)
            ->orWhereDate('created_at', $today)
            ->count();

        // Recent registrations & activities
        $recentChildren = Child::latest()->take(5)->get();
        $upcomingEvents = Event::where('event_date', '>=', $today)
            ->orderBy('event_date', 'asc')
            ->take(5)
            ->get();

        // Follow-ups overview
        $pendingFollowUps = FollowUp::where('status', 'pending')->count();
        $inProgressFollowUps = FollowUp::where('status', 'in_progress')->count();
        $highPriorityFollowUps = FollowUp::whereIn('status', ['pending', 'in_progress'])
            ->where('priority', 'high')
            ->count();

        // Breakdown stats
        $activeChildrenCount = Child::where('status', 'active')->count();
        $completedFollowUps = FollowUp::where('status', 'completed')->count();

        $monthlyAttendance = collect(range(5, 0))->map(function (int $monthsAgo) use ($today) {
            $monthStart = $today->copy()->startOfMonth()->subMonths($monthsAgo);
            $monthEnd = $monthStart->copy()->addMonth();
            $periodEnd = $monthStart->isSameMonth($today) ? now() : $monthEnd;
            $count = Attendance::query()->where(function ($query) use ($monthStart, $monthEnd, $periodEnd) {
                $query->where(function ($attendanceTime) use ($monthStart, $periodEnd) {
                    $attendanceTime->whereNotNull('attendance_time')
                        ->where('attendance_time', '>=', $monthStart)
                        ->where('attendance_time', '<', $periodEnd);
                })->orWhere(function ($createdAt) use ($monthStart, $periodEnd) {
                    $createdAt->whereNull('attendance_time')
                        ->where('created_at', '>=', $monthStart)
                        ->where('created_at', '<', $periodEnd);
                });
            })->count();

            return ['label' => $monthStart->format('M'), 'count' => $count];
        });

        $submissionCount = QuestionnaireResponse::whereNotNull('enumerator_invite_id')->count();
$recentSubmissions = QuestionnaireResponse::with('questionnaire.event')
    ->whereNotNull('enumerator_invite_id')
    ->latest('submitted_at')
    ->take(5)
    ->get();

        return view('admin.dashboard', compact(
            'totalChildren',
            'totalUsers',
            'totalEvents',
            'todayAttendance',
            'recentChildren',
            'upcomingEvents',
            'pendingFollowUps',
            'inProgressFollowUps',
            'highPriorityFollowUps',
            'activeChildrenCount',
            'completedFollowUps',
            'monthlyAttendance','submissionCount', 'recentSubmissions'
        ));
    }
}
