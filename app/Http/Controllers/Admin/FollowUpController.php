<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Child;
use App\Models\ChildInformation;
use App\Models\Event;
use App\Models\FollowUp;
use App\Models\FollowUpActivity;
use App\Models\Guardian;
use App\Models\Questionnaire;
use App\Models\QuestionnaireResponse;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FollowUpController extends Controller
{
    private const ASSIGNABLE_ROLES = [
        'admin',
        'child_officer',
        'field_officer',
        'enumerator',
    ];

    private const MODULES = [
        'children' => ['label' => 'Child Management', 'model' => Child::class],
        'guardians' => ['label' => 'Guardians', 'model' => Guardian::class],
        'events' => ['label' => 'Events', 'model' => Event::class],
        'attendance' => ['label' => 'Attendance', 'model' => Attendance::class],
        'questionnaires' => ['label' => 'Questionnaires', 'model' => Questionnaire::class],
        'questionnaire_responses' => ['label' => 'Questionnaire Responses', 'model' => QuestionnaireResponse::class],
        'child_information' => ['label' => 'Child Information', 'model' => ChildInformation::class],
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in([
                'pending',
                'in_progress',
                'completed',
                'overdue',
                'unassigned',
            ])],
            'module' => ['nullable', Rule::in(array_keys(self::MODULES))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $today = today();
        $followUps = FollowUp::query()
            ->with(['target', 'assignedTo'])
            ->when($filters['status'] ?? null, function ($query, $status) use ($today) {
                if ($status === 'overdue') {
                    $query->where('status', '!=', 'completed')
                        ->whereNotNull('next_follow_up_date')
                        ->whereDate('next_follow_up_date', '<', $today);
                } elseif ($status === 'unassigned') {
                    $query->whereNull('assigned_to')
                        ->where('status', '!=', 'completed');
                } else {
                    $query->where('status', $status);
                }
            })
            ->when($filters['module'] ?? null, function ($query, $module) {
                $query->whereHasMorph('target', self::MODULES[$module]['model']);
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $this->applySearch($query, $search);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'open' => FollowUp::where('status', '!=', 'completed')->count(),
            'unassigned' => FollowUp::where('status', '!=', 'completed')
                ->whereNull('assigned_to')
                ->count(),
            'inProgress' => FollowUp::where('status', 'in_progress')->count(),
            'overdue' => FollowUp::where('status', '!=', 'completed')
                ->whereNotNull('next_follow_up_date')
                ->whereDate('next_follow_up_date', '<', $today)
                ->count(),
        ];

        $officers = User::query()
            ->whereIn('role', self::ASSIGNABLE_ROLES)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $modules = collect(self::MODULES)
            ->mapWithKeys(fn (array $module, string $key) => [$key => $module['label']]);

        return view('admin.follow-ups.index', compact(
            'followUps',
            'stats',
            'officers',
            'modules'
        ));
    }

    public function targets(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'module' => ['required', Rule::in(array_keys(self::MODULES))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $module = $validated['module'];
        $search = trim($validated['search'] ?? '');
        $model = self::MODULES[$module]['model'];
        $query = $model::query();

        switch ($module) {
            case 'children':
                $query->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                    $q->where('child_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                }));
                break;
            case 'guardians':
                $query->with('child')
                    ->when($search !== '', fn ($q) => $q->where('full_name', 'like', "%{$search}%"));
                break;
            case 'events':
                $query->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('event_code', 'like', "%{$search}%");
                }));
                break;
            case 'attendance':
                $query->with(['child', 'event'])
                    ->when($search !== '', fn ($q) => $q->whereHas('child', function ($q) use ($search) {
                        $q->where('child_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })->orWhereHas('event', fn ($q) => $q->where('title', 'like', "%{$search}%")));
                break;
            case 'questionnaires':
                $query->with('event')
                    ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"));
                break;
            case 'questionnaire_responses':
                $query->with(['child', 'questionnaire'])
                    ->when($search !== '', fn ($q) => $q->whereHas('child', function ($q) use ($search) {
                        $q->where('child_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })->orWhereHas('questionnaire', fn ($q) => $q->where('title', 'like', "%{$search}%")));
                break;
            case 'child_information':
                $query->with('child')
                    ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('child', fn ($q) => $q->where('child_code', 'like', "%{$search}%")));
                break;
        }

        $records = $query->latest()
            ->limit(30)
            ->get()
            ->map(fn ($record) => [
                'id' => $record->getKey(),
                'label' => $this->targetOptionLabel($module, $record),
            ]);

        return response()->json(['data' => $records]);
    }

    public function store(Request $request)
    {
        $module = $request->input('module');
        $model = is_string($module) && isset(self::MODULES[$module])
            ? self::MODULES[$module]['model']
            : null;

        $validated = $request->validate([
            'module' => ['required', Rule::in(array_keys(self::MODULES))],
            'target_id' => [
                'required',
                'integer',
                Rule::exists($model ? (new $model())->getTable() : 'children', 'id'),
            ],
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->whereIn('role', self::ASSIGNABLE_ROLES)
                    ->where('status', 'active'),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
        ]);

        $target = $model::query()->findOrFail($validated['target_id']);

        $followUp = new FollowUp([
            'child_id' => $target instanceof Child ? $target->getKey() : null,
            'assigned_to' => $validated['assigned_to'] ?? null,
            'follow_up_date' => today(),
            'next_follow_up_date' => $validated['next_follow_up_date'] ?? null,
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'status' => 'pending',
            'priority' => $validated['priority'],
        ]);
        $followUp->target()->associate($target);
        $followUp->save();

        FollowUpActivity::create([
            'follow_up_id' => $followUp->id,
            'user_id' => auth()->id(),
            'activity' => 'Follow-up created.',
        ]);

        return redirect()
            ->route('admin.follow-ups.index', ['module' => $module])
            ->with('success', 'Follow-up created successfully.');
    }

    public function update(Request $request, FollowUp $followUp)
    {
        $validated = $request->validate([
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->whereIn('role', self::ASSIGNABLE_ROLES)
                    ->where('status', 'active'),
            ],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'action_taken' => ['nullable', 'string', 'max:5000'],
            'next_follow_up_date' => ['nullable', 'date'],
            'filter_status' => ['nullable', Rule::in([
                'pending',
                'in_progress',
                'completed',
                'overdue',
                'unassigned',
            ])],
            'filter_module' => ['nullable', Rule::in(array_keys(self::MODULES))],
            'filter_search' => ['nullable', 'string', 'max:100'],
        ]);

        $returnFilters = array_filter([
            'status' => $validated['filter_status'] ?? null,
            'module' => $validated['filter_module'] ?? null,
            'search' => $validated['filter_search'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');
        unset(
            $validated['filter_status'],
            $validated['filter_module'],
            $validated['filter_search']
        );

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
        if ($followUp->next_follow_up_date?->format('Y-m-d') !== $newDate) {
            $changes[] = 'Due date ' . ($newDate ? 'set to ' . $newDate : 'cleared') . '.';
        }
        if (trim($validated['action_taken'] ?? '') !== '') {
            $changes[] = 'Progress note: ' . trim($validated['action_taken']);
        }

        $followUp->update($validated);
        if ($changes) {
            FollowUpActivity::create([
                'follow_up_id' => $followUp->id,
                'user_id' => auth()->id(),
                'activity' => implode(' ', $changes),
            ]);
        }

        return redirect()
            ->route('admin.follow-ups.index', $returnFilters)
            ->with('success', 'Follow-up updated successfully.');
    }

    private function applySearch(Builder $query, string $search): void
    {
        $query->where(function (Builder $query) use ($search) {
            $query->where('category', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('assignedTo', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
                ->orWhereHasMorph('target', array_column(self::MODULES, 'model'), function (
                    Builder $q,
                    string $type
                ) use ($search) {
                    if ($type === Child::class) {
                        $q->where('child_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    } elseif ($type === Guardian::class) {
                        $q->where('full_name', 'like', "%{$search}%");
                    } elseif ($type === Event::class) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('event_code', 'like', "%{$search}%");
                    } elseif ($type === Attendance::class) {
                        $q->whereHas('child', fn (Builder $child) => $child
                            ->where('child_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%"))
                            ->orWhereHas('event', fn (Builder $event) => $event
                                ->where('title', 'like', "%{$search}%"));
                    } elseif ($type === Questionnaire::class) {
                        $q->where('title', 'like', "%{$search}%");
                    } elseif ($type === QuestionnaireResponse::class) {
                        $q->whereHas('child', fn (Builder $child) => $child
                            ->where('child_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%"))
                            ->orWhereHas('questionnaire', fn (Builder $questionnaire) => $questionnaire
                                ->where('title', 'like', "%{$search}%"));
                    } elseif ($type === ChildInformation::class) {
                        $q->where('title', 'like', "%{$search}%");
                    }
                });
        });
    }

    private function targetOptionLabel(string $module, object $record): string
    {
        return match ($module) {
            'children' => trim(implode(' ', array_filter([
                $record->first_name,
                $record->middle_name,
                $record->last_name,
            ]))) . ' (' . $record->child_code . ')',
            'guardians' => $record->full_name . ' — ' . ($record->child?->child_code ?? 'Child unavailable'),
            'events' => $record->title . ' (' . $record->event_code . ')',
            'attendance' => ($record->child?->child_code ?? 'Child unavailable')
                . ' — ' . ($record->event?->title ?? 'Event unavailable'),
            'questionnaires' => $record->title
                . ($record->event ? ' — ' . $record->event->title : ''),
            'questionnaire_responses' => ($record->child?->child_code ?? 'Child unavailable')
                . ' — ' . ($record->questionnaire?->title ?? 'Questionnaire response'),
            'child_information' => $record->title
                . ' — ' . ($record->child?->child_code ?? 'Child unavailable'),
        };
    }
}
