<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print ID Cards | KFHI-CMS</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;background:#eef2f0;color:#142336;font-family:Arial,Helvetica,sans-serif}
        .toolbar{position:sticky;top:0;z-index:5;display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:14px 20px;background:#063c30;color:#fff}
        .toolbar a,.toolbar button{padding:9px 14px;border:0;border-radius:8px;background:#fff;color:#063c30;font:inherit;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer}
        .toolbar form{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0}
        .toolbar input[type=text],.toolbar select{padding:9px 11px;border:0;border-radius:8px;font:inherit;font-size:13px}
        .toolbar label{font-size:13px;display:flex;gap:6px;align-items:center}
        .note{padding:12px 20px;font-size:13px;color:#52665f}
        .sheet{display:grid;grid-template-columns:repeat(2,90mm);gap:6mm 8mm;justify-content:center;margin:0 auto 12mm;padding:8mm}
        .card{display:flex;gap:3mm;width:90mm;height:58mm;padding:3mm;border:.3mm solid #063c30;border-radius:3mm;background:#fff;overflow:hidden}
        .info{flex:1;min-width:0;display:flex;flex-direction:column}
        .brand{display:flex;align-items:center;gap:2mm;padding-bottom:1.5mm;margin-bottom:2mm;border-bottom:.3mm solid #cfe3d8}
        .brand img{width:8mm;height:8mm;object-fit:contain}
        .brand b{font-size:7pt;line-height:1.2;color:#063c30;letter-spacing:.2pt}
        .name{font-size:10pt;font-weight:700;line-height:1.25;color:#142336;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical}
        .code{margin-top:1.5mm;font-family:ui-monospace,Menlo,monospace;font-size:8.5pt;font-weight:700;color:#075b46}
        .meta{margin-top:auto;font-size:7pt;line-height:1.5;color:#52665f}
        .qr{display:flex;flex-direction:column;align-items:center;justify-content:center;width:31mm;flex:0 0 31mm}
        .qr img{width:30mm;height:30mm}
        .qr small{margin-top:1mm;font-size:5.5pt;color:#718096;text-align:center}
        .pager{display:flex;justify-content:center;gap:12px;padding:10px 0 30px;font-size:13px}
        .pager a{padding:8px 14px;border-radius:8px;background:#fff;color:#075b46;font-weight:700;text-decoration:none}
        @page{size:A4;margin:0}
        @media print{
            body{background:#fff}
            .no-print{display:none !important}
            .sheet{margin:0;page-break-after:always;break-after:page}
            .sheet:last-of-type{page-break-after:auto;break-after:auto}
        }
    </style>
</head>
<body>
<div class="toolbar no-print">
    <a href="{{ route('qr.bulk') }}">← Back</a>

    <form method="GET" action="{{ route('qr.cards') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or Child ID">
        <select name="gn_division">
    <option value="">All GN divisions</option>
    <option value="none" @selected(request('gn_division') === 'none')>No GN set</option>
    @foreach($divisions as $division)
        <option value="{{ $division }}" @selected(strcasecmp((string) request('gn_division'), $division) === 0)>{{ $division }}</option>
    @endforeach
</select>
        <label><input type="checkbox" name="recent" value="1" @checked(request()->boolean('recent'))> New in last 24 hours</label>
        <button type="submit">Filter</button>
    </form>

    <button type="button" onclick="window.print()" style="background:#36c99a">🖨 Print this page</button>
</div>

<div class="note no-print">
    {{ number_format($children->total()) }} cards match. Showing {{ $children->count() }} on this page ({{ ceil($children->count() / 8) }} A4 sheets). In the print window choose <strong>A4</strong>, margins <strong>None</strong> and tick <strong>Background graphics</strong>.
</div>

@forelse($children->chunk(8) as $sheet)
    <div class="sheet">
        @foreach($sheet as $child)
            @php
                $name = trim($child->first_name . ' ' . $child->middle_name . ' ' . $child->last_name);
                $qr = $child->qrCode;
            @endphp
            <div class="card">
                <div class="info">
                    <div class="brand">
                        <img src="{{ asset('images/logo.png') }}" alt="">
                        <b>KFHI CHILD<br>MANAGEMENT SYSTEM</b>
                    </div>
                    <div class="name">{{ $name }}</div>
                    <div class="code">{{ $child->child_code }}</div>
                    <div class="meta">
                        @if($child->gn_division)GN: {{ $child->gn_division }}<br>@endif
                        @if($child->school_name){{ $child->school_name }}@if($child->grade) · {{ $child->grade }}@endif @endif
                    </div>
                </div>
                <div class="qr">
                    @if($qr && $qr->qr_image_path)
                        <img src="{{ asset('storage/' . $qr->qr_image_path) }}" alt="QR code for {{ $child->child_code }}">
                    @else
                        <small>No QR image</small>
                    @endif
                    <small>Scan for attendance</small>
                </div>
            </div>
        @endforeach
    </div>
@empty
    <div class="note">No children with an active QR code match these filters.</div>
@endforelse

@if($children->hasPages())
    <div class="pager no-print">
        @if($children->previousPageUrl())<a href="{{ $children->previousPageUrl() }}">← Previous 40</a>@endif
        <span>Page {{ $children->currentPage() }} of {{ $children->lastPage() }}</span>
        @if($children->hasMorePages())<a href="{{ $children->nextPageUrl() }}">Next 40 →</a>@endif
    </div>
@endif
</body>
</html>