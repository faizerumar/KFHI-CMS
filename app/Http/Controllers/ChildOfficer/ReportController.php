<?php

namespace App\Http\Controllers\ChildOfficer;

use App\Http\Controllers\Controller;
use App\Models\Child;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $query = $this->childrenQuery($filters);

        $stats = [
            'total' => (clone $query)->count(),
            'active' => (clone $query)->where('status', 'active')->count(),
            'inactive' => (clone $query)->where('status', 'inactive')->count(),
            'overdue' => (clone $query)->whereHas('followUps', fn (Builder $followUps) => $followUps
                ->where('status', '!=', 'completed')
                ->whereNotNull('next_follow_up_date')
                ->whereDate('next_follow_up_date', '<', today()))->count(),
            'missing' => (clone $query)->where(function (Builder $missing) {
                $missing->whereNull('school_name')->orWhere('school_name', '')
                    ->orWhereNull('district')->orWhere('district', '')
                    ->orWhereDoesntHave('guardians');
            })->count(),
        ];

        $children = $query
            ->withCount([
                'guardians',
                'followUps as overdue_follow_ups_count' => fn (Builder $followUps) => $followUps
                    ->where('status', '!=', 'completed')
                    ->whereNotNull('next_follow_up_date')
                    ->whereDate('next_follow_up_date', '<', today()),
                'followUps as upcoming_follow_ups_count' => fn (Builder $followUps) => $followUps
                    ->where('status', '!=', 'completed')
                    ->whereDate('next_follow_up_date', '>=', today()),
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $districts = Child::query()->whereNotNull('district')->where('district', '!=', '')
            ->distinct()->orderBy('district')->pluck('district');
        $gnDivisions = Child::query()->whereNotNull('gn_division')->where('gn_division', '!=', '')
            ->distinct()->orderBy('gn_division')->pluck('gn_division');
        $grades = Child::query()->whereNotNull('grade')->where('grade', '!=', '')
            ->distinct()->orderBy('grade')->pluck('grade');
        $schools = Child::query()->whereNotNull('school_name')->where('school_name', '!=', '')
            ->distinct()->orderBy('school_name')->pluck('school_name');
        $genders = Child::query()->whereNotNull('gender')->where('gender', '!=', '')
            ->distinct()->orderBy('gender')->pluck('gender');

        return view('child_officer.reports.children', compact(
            'children', 'stats', 'districts', 'gnDivisions', 'grades', 'schools', 'genders', 'filters'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $query = $this->childrenQuery($filters)->withCount([
            'followUps as overdue_follow_ups_count' => fn (Builder $followUps) => $followUps
                ->where('status', '!=', 'completed')
                ->whereNotNull('next_follow_up_date')
                ->whereDate('next_follow_up_date', '<', today()),
            'followUps as upcoming_follow_ups_count' => fn (Builder $followUps) => $followUps
                ->where('status', '!=', 'completed')
                ->whereDate('next_follow_up_date', '>=', today()),
        ])->orderBy('child_code');

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Child Code', 'Full Name', 'Date of Birth', 'Age', 'Gender',
                'School', 'Grade', 'District', 'GN Division', 'Status',
                'Overdue Follow-ups', 'Upcoming Follow-ups',
            ]);

            $query->chunkById(200, function ($children) use ($output) {
                foreach ($children as $child) {
                    fputcsv($output, [
                        $child->child_code,
                        $this->fullName($child),
                        $child->date_of_birth?->format('Y-m-d'),
                        $child->date_of_birth?->age,
                        $child->gender,
                        $child->school_name,
                        $child->grade,
                        $child->district,
                        $child->gn_division,
                        $child->status,
                        $child->overdue_follow_ups_count,
                        $child->upcoming_follow_ups_count,
                    ]);
                }
            });

            fclose($output);
        }, 'child_report_' . now()->format('Y-m-d_His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'school' => ['nullable', 'string', 'max:255'],
            'gn_division' => ['nullable', 'string', 'max:150'],
            'gender' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'grade' => ['nullable', 'string', 'max:30'],
            'min_age' => ['nullable', 'integer', 'min:0', 'max:25'],
            'max_age' => ['nullable', 'integer', 'min:0', 'max:25', 'gte:min_age'],
            'follow_up' => ['nullable', Rule::in(['overdue', 'upcoming'])],
        ]);
    }

    private function childrenQuery(array $filters): Builder
    {
        return Child::query()
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $searchQuery) use ($search) {
                    $searchQuery->where('child_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            })
            ->when($filters['district'] ?? null, fn (Builder $query, string $value) => $query->where('district', $value))
            ->when($filters['school'] ?? null, fn (Builder $query, string $value) => $query->where('school_name', $value))
            ->when($filters['gn_division'] ?? null, fn (Builder $query, string $value) => $query->where('gn_division', $value))
            ->when($filters['gender'] ?? null, fn (Builder $query, string $value) => $query->where('gender', $value))
            ->when($filters['status'] ?? null, fn (Builder $query, string $value) => $query->where('status', $value))
            ->when($filters['grade'] ?? null, fn (Builder $query, string $value) => $query->where('grade', $value))
            ->when(isset($filters['min_age']), fn (Builder $query) => $query->whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '<=', today()->subYears((int) $filters['min_age'])->toDateString()))
            ->when(isset($filters['max_age']), fn (Builder $query) => $query->whereNotNull('date_of_birth')
                ->whereDate('date_of_birth', '>', today()->subYears((int) $filters['max_age'] + 1)->toDateString()))
            ->when($filters['follow_up'] ?? null, function (Builder $query, string $followUpStatus) {
                $query->whereHas('followUps', function (Builder $followUps) use ($followUpStatus) {
                    $followUps->where('status', '!=', 'completed');
                    if ($followUpStatus === 'overdue') {
                        $followUps->whereNotNull('next_follow_up_date')->whereDate('next_follow_up_date', '<', today());
                    } else {
                        $followUps->whereDate('next_follow_up_date', '>=', today());
                    }
                });
            });
    }

    private function fullName(Child $child): string
    {
        return implode(' ', array_filter([
            $child->first_name,
            $child->middle_name,
            $child->last_name,
        ], static fn ($part) => filled($part)));
    }
}
