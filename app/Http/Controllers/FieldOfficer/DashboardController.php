<?php

namespace App\Http\Controllers\FieldOfficer;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\FollowUp;
use App\Models\FollowUpActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'field_officer', 403);

        $assigned = FollowUp::query()
            ->where('assigned_to', $request->user()->id)
            ->where(function (Builder $query) {
                $query->where('target_type', Child::class)
                    ->orWhere(function (Builder $legacyQuery) {
                        $legacyQuery->whereNull('target_type')->whereNotNull('child_id');
                    });
            });

        $today = today();
        $stats = [
            'open' => (clone $assigned)->where('status', '!=', 'completed')->count(),
            'due_today' => (clone $assigned)->where('status', '!=', 'completed')
                ->whereDate('next_follow_up_date', $today)->count(),
            'overdue' => (clone $assigned)->where('status', '!=', 'completed')
                ->whereNotNull('next_follow_up_date')->whereDate('next_follow_up_date', '<', $today)->count(),
            'completed' => (clone $assigned)->where('status', 'completed')->count(),
        ];

        $allFollowUps = (clone $assigned)->with('child')
            ->orderByRaw('CASE WHEN status = ? THEN 1 ELSE 0 END', ['completed'])
            ->orderByRaw('CASE WHEN next_follow_up_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('next_follow_up_date')
            ->latest('updated_at')
            ->get();

        $followUps = $allFollowUps->where('status', '!=', 'completed')->values();
        $fieldVisits = $allFollowUps->filter(fn (FollowUp $followUp) => $followUp->next_follow_up_date !== null)->values();
        $workSummary = [
            'total' => $allFollowUps->count(),
            'pending' => $allFollowUps->where('status', 'pending')->count(),
            'in_progress' => $allFollowUps->where('status', 'in_progress')->count(),
            'completed' => $allFollowUps->where('status', 'completed')->count(),
            'completion_rate' => $allFollowUps->isEmpty() ? 0 : (int) round($allFollowUps->where('status', 'completed')->count() / $allFollowUps->count() * 100),
        ];

        $recentChildren = Child::query()
            ->whereIn('id', (clone $assigned)->select('child_id')->whereNotNull('child_id'))
            ->orderByDesc('updated_at')
            ->get();

        $greeting = match (true) {
            now()->hour < 12 => 'Good morning',
            now()->hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        return view('field_officer.dashboard', compact('stats', 'followUps', 'fieldVisits', 'recentChildren', 'workSummary', 'greeting'));
    }

    public function updateFollowUp(Request $request, FollowUp $followUp)
    {
        abort_unless($request->user()->role === 'field_officer', 403);

        $assigned = FollowUp::query()->whereKey($followUp->id)
            ->where('assigned_to', $request->user()->id)
            ->where(function (Builder $query) {
                $query->where('target_type', Child::class)
                    ->orWhere(function (Builder $legacyQuery) {
                        $legacyQuery->whereNull('target_type')->whereNotNull('child_id');
                    });
            })->firstOrFail();

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'action_taken' => ['nullable', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date'],
        ]);

        $activity = [];
        if ($assigned->status !== $validated['status']) {
            $activity[] = 'Status changed to ' . str_replace('_', ' ', $validated['status']) . '.';
        }

        $newDate = $validated['next_follow_up_date'] ?? null;
        if ($assigned->next_follow_up_date?->format('Y-m-d') !== $newDate) {
            $activity[] = $newDate ? 'Next visit scheduled for ' . $newDate . '.' : 'Next visit date cleared.';
        }

        $note = trim($validated['action_taken'] ?? '');
        if ($note !== '') {
            $existingNotes = trim($assigned->action_taken ?? '');
            $assigned->action_taken = $existingNotes === '' ? $note : $existingNotes . "\n\n" . $note;
            $activity[] = 'Visit outcome: ' . $note;
        }

        $assigned->status = $validated['status'];
        $assigned->next_follow_up_date = $newDate;
        $assigned->save();

        if ($activity !== []) {
            FollowUpActivity::create([
                'follow_up_id' => $assigned->id,
                'user_id' => $request->user()->id,
                'activity' => implode(' ', $activity),
            ]);
        }

        return redirect()->route('field_officer.dashboard')
            ->with('success', 'Your follow-up update has been saved.');
    }
}
