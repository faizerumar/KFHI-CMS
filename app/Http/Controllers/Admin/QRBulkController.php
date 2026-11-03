<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Services\QRCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QRBulkController extends Controller
{
    /** Children handled per request, so one request never runs long. */
    private const BATCH = 40;

    /** Status page with the GN picker, "Generate" button and progress bar. */
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $gn = $this->gnFilter($request);

        $total = Child::applyFilters(['gn_division' => $gn])->count();
        $missing = $this->missing($gn)->count();

        return view('admin.qr_codes.bulk', [
            'total'     => $total,
            'withQr'    => $total - $missing,
            'missing'   => $missing,
            'gn'        => $gn,
            'divisions' => $this->divisions(),
        ]);
    }

    /** Generate QR codes for the next batch of children (in the chosen GN) that have no active QR code. */
    public function run(Request $request, QRCodeService $service): JsonResponse
    {
        $this->authorizeAdmin();
        set_time_limit(120);

        $after = (int) $request->input('after', 0);
        $gn = $this->gnFilter($request);

        $children = $this->missing($gn)
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(self::BATCH)
            ->get();

        $processed = 0;
        $failed = [];

        foreach ($children as $child) {
            try {
                $service->generateForChild($child);
                $processed++;
            } catch (\Throwable $e) {
                report($e);
                $failed[] = $child->child_code;
            }
        }

        $lastId = $children->isEmpty() ? $after : $children->last()->id;

        return response()->json([
            'processed' => $processed,
            'failed'    => $failed,
            'last_id'   => $lastId,
            'remaining' => $this->missing($gn)->where('id', '>', $lastId)->count(),
        ]);
    }

    /** Printable ID card sheet: 8 cards per A4 page. */
    public function cards(Request $request): View
    {
        $this->authorizeAdmin();

        $activeQr = function ($query) use ($request) {
            $query->where('status', 'active');

            if ($request->boolean('recent')) {
                $query->where('created_at', '>=', now()->subDay());
            }
        };

        $children = Child::applyFilters($request->only(['search', 'gn_division']))
            ->whereHas('qrCode', $activeQr)
            ->with(['qrCode' => $activeQr])
            ->orderBy('child_code')
            ->paginate(40)
            ->withQueryString();

        return view('admin.qr_codes.cards', [
            'children'  => $children,
            'divisions' => $this->divisions(),
        ]);
    }

    /** Children (optionally only in one GN division) that have no active QR code. */
    private function missing(?string $gn = null)
    {
        return Child::applyFilters(['gn_division' => $gn])
            ->whereDoesntHave('qrCode', fn ($q) => $q->where('status', 'active'));
    }

    /** Selected GN division from the request, or null for "all". */
    private function gnFilter(Request $request): ?string
    {
        $gn = trim((string) $request->input('gn_division', ''));

        return $gn === '' ? null : $gn;
    }

    /** Distinct GN divisions for the dropdowns. */
    private function divisions()
    {
        return Child::whereNotNull('gn_division')
            ->where('gn_division', '!=', '')
            ->distinct()
            ->orderBy('gn_division')
            ->pluck('gn_division');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }
}