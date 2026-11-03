@extends('layouts.admin')

@section('title', 'QR Codes & ID Cards')
@section('page_title', 'QR Codes & ID Cards')
@section('page_description', 'Generate QR codes for many children at once and print their ID cards.')

@section('styles')
<style>
    .qb-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:18px}
    .qb-stat{background:#fff;border:1px solid #e3e9ee;border-radius:14px;padding:18px}
    .qb-stat strong{display:block;font-size:26px;color:#111d2d}
    .qb-stat span{color:#718096;font-size:12px}
    .qb-card{max-width:760px;background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:24px;margin-bottom:18px}
    .qb-card h2{margin:0 0 8px;font-size:16px;color:#063c30}
    .qb-card p{margin:0 0 14px;color:#52665f;font-size:13px;line-height:1.7}
    .qb-bar{height:14px;border-radius:999px;background:#e9eef2;overflow:hidden;margin:16px 0 8px}
    .qb-bar div{height:100%;width:0;background:linear-gradient(90deg,#07835e,#36c99a);transition:width .25s}
    .qb-status{font-size:13px;color:#35465b}
    .qb-fail{margin-top:10px;padding:12px;border-radius:9px;background:#fff0ef;color:#a43a35;font-size:12px;word-break:break-word}
    .qb-ok{margin-top:10px;padding:12px;border-radius:9px;background:#e9f8f1;color:#176b4d;font-size:13px;font-weight:600}
</style>
@endsection

@section('content')
<div style="margin-bottom:18px">
    <a href="{{ route('children.index') }}" class="btn btn-secondary">← Back to Children</a>
</div>

<form method="GET" action="{{ route('qr.bulk') }}" class="qb-card" style="padding:16px 24px">
    <h2 style="margin-bottom:10px">Choose GN division</h2>
    <select name="gn_division" onchange="this.form.submit()"
            style="padding:10px 12px;border:1px solid #d7e1e8;border-radius:9px;font-size:13px;min-width:260px;max-width:100%">
        <option value="">All GN divisions</option>
        <option value="none" @selected($gn === 'none')>No GN set</option>
        @foreach($divisions as $division)
            <option value="{{ $division }}" @selected(strcasecmp((string) $gn, $division) === 0)>{{ $division }}</option>
        @endforeach
    </select>
</form>

<div class="qb-grid">
    <div class="qb-stat"><strong>{{ number_format($total) }}</strong><span>{{ $gn ? 'Children in this GN division' : 'Children in the system' }}</span></div>
    <div class="qb-stat"><strong>{{ number_format($withQr) }}</strong><span>Already have a QR code</span></div>
    <div class="qb-stat"><strong id="missing-count">{{ number_format($missing) }}</strong><span>Need a QR code</span></div>
</div>

<div class="qb-card">
    <h2>1. Generate QR codes</h2>
    <p>Creates a QR code for every child who doesn't have an active one. Children who already have a code are left alone, so cards you've already printed keep working. You can stop and press the button again at any time to continue.</p>
@if($gn)<p><strong>Only {{ $gn === 'none' ? 'children with no GN division' : 'children in ' . $gn }} will be processed.</strong></p>@endif

    <button type="button" id="start" class="btn btn-primary" @disabled($missing === 0)>
        {{ $missing === 0 ? 'All children have QR codes' : 'Generate QR codes for ' . number_format($missing) . ' children' }}
    </button>

    <div class="qb-bar" id="bar-wrap" hidden><div id="bar"></div></div>
    <div class="qb-status" id="status"></div>
    <div class="qb-fail" id="failures" hidden></div>
    <div class="qb-ok" id="done" hidden></div>
</div>

<div class="qb-card">
    <h2>2. Print ID cards</h2>
    <p>Opens a print sheet with 8 ID cards per A4 page{{ $gn ? ' for the selected GN division' : '' }}. You can narrow it down further, or print only the cards created in the last 24 hours.</p>
    <a href="{{ route('qr.cards', array_filter(['gn_division' => $gn])) }}" class="btn btn-secondary">Open print sheet</a>
    <a href="{{ route('children.export', array_filter(['gn_division' => $gn])) }}" class="btn btn-secondary" style="margin-left:8px">⬇ Export these children (CSV)</a>
</div>
@endsection

@section('scripts')
<script>
(() => {
    const startButton = document.getElementById('start');
    const barWrap = document.getElementById('bar-wrap');
    const bar = document.getElementById('bar');
    const status = document.getElementById('status');
    const failures = document.getElementById('failures');
    const done = document.getElementById('done');
    const missingCount = document.getElementById('missing-count');
    const total = {{ (int) $missing }};
    const runUrl = @json(route('qr.bulk.run'));
    const csrf = @json(csrf_token());
    const gn = @json($gn);

    let after = 0, created = 0, failed = [];

    function show() {
        const handled = created + failed.length;
        bar.style.width = (total ? Math.min(100, Math.round(handled / total * 100)) : 100) + '%';
        status.textContent = handled + ' of ' + total + ' done…';
        missingCount.textContent = Math.max(0, total - created).toLocaleString();
    }

    async function step() {
        try {
            const response = await fetch(runUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                body: JSON.stringify({after, gn_division: gn})
            });
            if (!response.ok) throw new Error('Server answered ' + response.status);

            const data = await response.json();
            created += data.processed;
            failed = failed.concat(data.failed);
            after = data.last_id;
            show();

            if (data.remaining > 0) return step();

            status.textContent = '';
            done.hidden = false;
            done.textContent = 'Finished. ' + created.toLocaleString() + ' QR codes created.' + (failed.length ? ' ' + failed.length + ' failed (see below).' : '');
            if (failed.length) {
                failures.hidden = false;
                failures.textContent = 'These Child IDs failed: ' + failed.join(', ');
            }
            startButton.textContent = 'Done';
        } catch (error) {
            status.textContent = 'Stopped: ' + error.message + '. Press the button to continue where it stopped.';
            startButton.disabled = false;
            startButton.textContent = 'Continue';
        }
    }

    startButton.addEventListener('click', () => {
        startButton.disabled = true;
        startButton.textContent = 'Working…';
        barWrap.hidden = false;
        done.hidden = true;
        show();
        step();
    });
})();
</script>
@endsection