<?php

namespace App\Http\Controllers\ChildOfficer;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\FollowUp;
use App\Models\FollowUpActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FollowUpController extends Controller
{
    private const ASSIGNABLE_ROLES = ['admin', 'child_officer', 'field_officer', 'enumerator'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'overdue', 'unassigned'])],
            'priority' => ['nullable', Rule::in(['low', 'medium', 'high'])],
            'due' => ['nullable', Rule::in(['upcoming', 'unscheduled'])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $baseQuery = $this->childFollowUps();
        $today = today();
        $followUps = (clone $baseQuery)
            ->with(['child', 'assignedTo', 'activities.user'])
            ->when($filters['status'] ?? null, function (Builder $query, string $status) use ($today) {
                if ($status === 'overdue') {
                    $query->where('status', '!=', 'completed')
                        ->whereNotNull('next_follow_up_date')
                        ->whereDate('next_follow_up_date', '<', $today);
                } elseif ($status === 'unassigned') {
                    $query->whereNull('assigned_to')->where('status', '!=', 'completed');
                } else {
                    $query->where('status', $status);
                }
            })
            ->when($filters['priority'] ?? null, fn (Builder $query, string $priority) => $query->where('priority', $priority))
            ->when($filters['due'] ?? null, function (Builder $query, string $due) use ($today) {
                $query->where('status', '!=', 'completed');
                if ($due === 'upcoming') {
                    $query->whereDate('next_follow_up_date', '>=', $today);
                } else {
                    $query->whereNull('next_follow_up_date');
                }
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $query) use ($search) {
                $query->where('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('action_taken', 'like', "%{$search}%")
                        ->orWhereHas('child', function (Builder $childQuery) use ($search) {
                            $childQuery->where('child_code', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('middle_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'open' => (clone $baseQuery)->where('status', '!=', 'completed')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'overdue' => (clone $baseQuery)->where('status', '!=', 'completed')
                ->whereNotNull('next_follow_up_date')->whereDate('next_follow_up_date', '<', $today)->count(),
            'upcoming' => (clone $baseQuery)->where('status', '!=', 'completed')
                ->whereDate('next_follow_up_date', '>=', $today)->count(),
        ];

        $children = Child::query()->orderBy('child_code')->get();
        $officers = User::query()->whereIn('role', self::ASSIGNABLE_ROLES)
            ->where('status', 'active')->orderBy('name')->get(['id', 'name', 'role']);

        return view('child_officer.follow_ups.index', compact('followUps', 'stats', 'children', 'officers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_id' => ['required', 'integer', 'exists:children,id'],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->whereIn('role', self::ASSIGNABLE_ROLES)->where('status', 'active')],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
        ]);

        $child = Child::findOrFail($validated['child_id']);
        $followUp = new FollowUp([
            'child_id' => $child->id,
            'assigned_to' => $validated['assigned_to'] ?? auth()->id(),
            'follow_up_date' => today(),
            'next_follow_up_date' => $validated['next_follow_up_date'] ?? null,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'status' => 'pending',
            'priority' => $validated['priority'],
        ]);
        $followUp->target()->associate($child);
        $followUp->save();

        FollowUpActivity::create([
            'follow_up_id' => $followUp->id,
            'user_id' => auth()->id(),
            'activity' => 'Follow-up created.',
        ]);

        return redirect()->route('child_officer.follow-ups.index')
            ->with('success', 'Follow-up created successfully.');
    }

    public function update(Request $request, FollowUp $followUp)
    {
        abort_unless(in_array($followUp->target_type, [Child::class, null], true) && $followUp->child_id, 404);

        $validated = $request->validate([
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->whereIn('role', self::ASSIGNABLE_ROLES)->where('status', 'active')],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'action_taken' => ['nullable', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date'],
            'filter_status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'overdue', 'unassigned'])],
            'filter_priority' => ['nullable', Rule::in(['low', 'medium', 'high'])],
            'filter_due' => ['nullable', Rule::in(['upcoming', 'unscheduled'])],
            'filter_search' => ['nullable', 'string', 'max:100'],
        ]);

        $changes = [];
        if ($followUp->status !== $validated['status']) {
            $changes[] = 'Status changed from ' . str_replace('_', ' ', $followUp->status)
                . ' to ' . str_replace('_', ' ', $validated['status']) . '.';
        }
        if ((string) $followUp->assigned_to !== (string) ($validated['assigned_to'] ?? '')) {
            $assignee = isset($validated['assigned_to']) ? User::find($validated['assigned_to'])?->name : null;
            $changes[] = 'Assigned to ' . ($assignee ?: 'unassigned') . '.';
        }
        $newDate = $validated['next_follow_up_date'] ?? null;
        $oldDate = $followUp->next_follow_up_date?->format('Y-m-d');
        if ($oldDate !== $newDate) {
            $changes[] = 'Due date ' . ($newDate ? 'set to ' . $newDate : 'cleared') . '.';
        }

        $note = trim($validated['action_taken'] ?? '');
        if ($note !== '') {
            $existingNotes = trim($followUp->action_taken ?? '');
            $followUp->action_taken = $existingNotes === '' ? $note : $existingNotes . "\n\n" . $note;
            $changes[] = 'Progress note: ' . $note;
        }

        $followUp->assigned_to = $validated['assigned_to'] ?? null;
        $followUp->status = $validated['status'];
        $followUp->next_follow_up_date = $newDate;
        if ($followUp->target_type === null) {
            $followUp->target()->associate(Child::findOrFail($followUp->child_id));
        }
        $followUp->save();

        if ($changes) {
            FollowUpActivity::create([
                'follow_up_id' => $followUp->id,
                'user_id' => auth()->id(),
                'activity' => implode(' ', $changes),
            ]);
        }

        $filters = array_filter([
            'status' => $validated['filter_status'] ?? null,
            'priority' => $validated['filter_priority'] ?? null,
            'due' => $validated['filter_due'] ?? null,
            'search' => $validated['filter_search'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');

        return redirect()->route('child_officer.follow-ups.index', $filters)
            ->with('success', 'Follow-up updated successfully.');
    }

    private function childFollowUps(): Builder
    {
        return FollowUp::query()->where(function (Builder $query) {
            $query->where('target_type', Child::class)
                ->orWhere(function (Builder $legacyQuery) {
                    $legacyQuery->whereNull('target_type')->whereNotNull('child_id');
                });
        });
    }
}
