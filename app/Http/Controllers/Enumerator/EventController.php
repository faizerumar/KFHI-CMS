<?php

namespace App\Http\Controllers\Enumerator;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Child;
use App\Models\Event;
use App\Models\QRCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function attendance(Request $request, Event $event): View
    {
        $this->authorizeEvent($request, $event);
        abort_unless($event->enable_attendance, 404);
        $attendances = Attendance::with('child')->where('event_id', $event->id)->where('marked_by', $request->user()->id)->latest('attendance_time')->get();

        return view('enumerator.attendance', compact('event', 'attendances'));
    }

    public function scan(Request $request, Event $event): JsonResponse
    {
        $this->authorizeEvent($request, $event);
        abort_unless($event->enable_attendance, 404);
        $validated = $request->validate(['token' => ['required', 'string', 'max:2048']]);
        $scannedValue = trim($validated['token']);
        $path = parse_url($scannedValue, PHP_URL_PATH);
        $marker = 'qr/scan/';
        $markerPosition = is_string($path) ? strrpos($path, $marker) : false;
        $token = $markerPosition === false
            ? $scannedValue
            : substr($path, $markerPosition + strlen($marker));
        $token = trim($token, "/ \t\n\r\0\x0B");

        if ($token === '') {
            return response()->json(['success' => false, 'message' => 'Invalid QR code token.'], 400);
        }

        $qrCode = QRCode::with('child')->where('token_hash', hash('sha256', $token))->where('status', 'active')->first();
        if (!$qrCode || !$qrCode->child || $qrCode->child->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Invalid QR code or inactive child.'], 404);
        }

        $attendance = Attendance::firstOrCreate(
            ['event_id' => $event->id, 'child_id' => $qrCode->child_id],
            ['marked_by' => $request->user()->id, 'attendance_time' => now(), 'method' => 'qr', 'status' => 'present']
        );
        if (!$attendance->wasRecentlyCreated) {
            return response()->json(['success' => false, 'message' => 'Attendance was already recorded for this child.'], 409);
        }

        return response()->json(['success' => true, 'message' => 'Attendance recorded.', 'child' => ['code' => $qrCode->child->child_code, 'name' => trim($qrCode->child->first_name.' '.$qrCode->child->last_name)]]);
    }

    public function manualAttendance(Request $request, Event $event): RedirectResponse
    {
        $this->authorizeEvent($request, $event);
        abort_unless($event->enable_attendance, 404);
        $validated = $request->validate([
            'child_code' => ['required', 'string', 'exists:children,child_code'],
            'status' => ['required', 'in:present,absent'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);
        $child = Child::where('child_code', $validated['child_code'])->firstOrFail();
        abort_unless($child->status === 'active', 422);
        Attendance::updateOrCreate(
            ['event_id' => $event->id, 'child_id' => $child->id],
            ['marked_by' => $request->user()->id, 'attendance_time' => now(), 'method' => 'manual', 'status' => $validated['status'], 'remarks' => $validated['remarks'] ?? null]
        );

        return back()->with('success', 'Attendance record saved.');
    }

    private function authorizeEvent(Request $request, Event $event): void
    {
        abort_unless($request->user()->role === 'enumerator', 403);
        abort_unless($request->user()->enumeratorEvents()->whereKey($event->id)->exists(), 403);
    }
}
