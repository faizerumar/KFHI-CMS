<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventAttendanceExportController extends Controller
{
    public function __invoke(Event $event): StreamedResponse
    {
        // Same rule as the bulk QR pages: admin only.
        abort_unless(auth()->user()?->role === 'admin', 403);

        $slug = Str::slug($event->title)
            ?: (Str::slug($event->event_code) ?: 'event-' . $event->id);

        $filename = 'attendance-' . $slug . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($event) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so Excel shows Sinhala / Tamil names correctly.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                '#', 'Child Code', 'Child Name', 'Date', 'Time',
                'Status', 'Method', 'Marked By', 'Remarks',
            ]);

            $rows = Attendance::query()
                ->where('event_id', $event->id)
                ->with(['child', 'markedBy'])
                ->orderBy('attendance_time')
                ->orderBy('id')
                ->lazy(500);

            $i = 0;
            foreach ($rows as $a) {
                $child = $a->child;

                $name = $child
                    ? trim(implode(' ', array_filter([
                        $child->first_name,
                        $child->middle_name,
                        $child->last_name,
                    ])))
                    : '';

                fputcsv($out, array_map([$this, 'safe'], [
                    ++$i,
                    $child?->child_code,
                    $name,
                    $a->attendance_time?->format('Y-m-d'),
                    $a->attendance_time?->format('h:i A'),
                    ucfirst((string) $a->status),
                    strtoupper((string) $a->method),
                    $a->markedBy?->name,
                    $a->remarks,
                ]));
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Stops Excel from running text that starts with = + - @ as a formula.
     */
    private function safe($value)
    {
        if (is_string($value) && preg_match('/^[=+\-@\t\r]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }
}