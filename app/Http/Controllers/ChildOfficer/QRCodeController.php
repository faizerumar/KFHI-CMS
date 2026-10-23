<?php

namespace App\Http\Controllers\ChildOfficer;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\QRCode;
use App\Models\Questionnaire;
use App\Services\QRCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QRCodeController extends Controller
{
    public function generate(Child $child, QRCodeService $qrCodeService): RedirectResponse
    {
        abort_unless(in_array(auth()->user()->role, ['child_officer', 'admin'], true), 403);
        $child->qrCode()->where('status', 'active')->update(['status' => 'inactive']);
        $qrCodeService->generateForChild($child);

        return redirect()->route('child_officer.children.show', $child)
            ->with('success', 'QR code generated successfully.');
    }

    public function show(Child $child): View
    {
        abort_unless(in_array(auth()->user()->role, ['child_officer', 'admin'], true), 403);
        $qrCode = $child->qrCode;
        return view('child_officer.qr.show', compact('child', 'qrCode'));
    }

    public function scan()
    {
        abort_unless(in_array(auth()->user()->role, ['child_officer', 'field_officer', 'enumerator', 'admin'], true), 403);

        return view('child_officer.qr.scan');
    }

    public function lookup(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['child_officer', 'field_officer', 'enumerator', 'admin'], true), 403);

        $request->validate([
            'token' => 'required|string',
        ]);

        $scannedValue = trim($request->token);

        // Accept both a raw token and the URL embedded in generated child QR codes.
        $path = parse_url($scannedValue, PHP_URL_PATH);
        $marker = 'qr/scan/';
        $markerPosition = is_string($path) ? strrpos($path, $marker) : false;
        $token = $markerPosition === false
            ? $scannedValue
            : substr($path, $markerPosition + strlen($marker));
        $token = trim($token, "/ \t\n\r\0\x0B");

        if ($token === '') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR code token.',
            ], 400);
        }

        // Hash the original token exactly like QRCodeService.
        $tokenHash = hash('sha256', $token);

        // Find the active QR code.
        $qrCode = QRCode::with('child')
            ->where('token_hash', $tokenHash)
            ->where('status', 'active')
            ->first();

        if (!$qrCode) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or inactive QR code.',
            ], 404);
        }

        $child = $qrCode->child;

        if (!$child) {
            return response()->json([
                'success' => false,
                'message' => 'Child record not found.',
            ], 404);
        }

        if ($child->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This child record is inactive.',
            ], 422);
        }

        $qrCode->update([
            'last_scanned_at' => now(),
        ]);

        $questionnaires = collect();
        if ($request->user()->role === 'enumerator') {
            $eventIds = $request->user()->enumeratorEvents()->pluck('events.id');
            $questionnaires = Questionnaire::with('event')
                ->whereIn('event_id', $eventIds)
                ->where('status', 'published')
                ->whereHas('event', fn ($query) => $query->where('enable_questionnaires', true))
                ->whereDoesntHave('responses', fn ($query) => $query->where('child_id', $child->id))
                ->get();
        }

        return response()->json([
            'success' => true,
            'message' => 'Child identified successfully.',

            'child' => [
                'id' => $child->id,

                'child_code' => $child->child_code,

                'full_name' => implode(' ', array_filter([
                    $child->first_name,
                    $child->middle_name,
                    $child->last_name,
                ], static fn ($part) => filled($part))),

                'gender' => $child->gender,

                'date_of_birth' => $child->date_of_birth
                    ? $child->date_of_birth->format('Y-m-d')
                    : null,

                'school_name' => $child->school_name,

                'grade' => $child->grade,

                'district' => $child->district,

                'gn_division' => $child->gn_division,

                'status' => $child->status,
            ],
            'questionnaires' => $questionnaires->map(fn (Questionnaire $questionnaire) => [
                'title' => $questionnaire->title,
                'event' => $questionnaire->event->title,
                'url' => route('questionnaires.responses.create', [$questionnaire, $child]),
            ])->values(),
        ]);
    }
}
