@extends('layouts.admin')

@section('title', 'Import Preview')
@section('page_title', 'Import Preview')
@section('page_description', 'Check the results below. Nothing has been saved yet.')

@section('styles')
<style>
    .pv-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:18px}
    .pv-stat{background:#fff;border:1px solid #e3e9ee;border-radius:14px;padding:16px}
    .pv-stat strong{display:block;font-size:24px;color:#111d2d}
    .pv-stat span{color:#718096;font-size:12px}
    .pv-stat.good strong{color:#08734e}
    .pv-stat.bad strong{color:#b42318}
    .pv-card{background:#fff;border:1px solid #e3e9ee;border-radius:16px;padding:22px;margin-bottom:18px}
    .pv-card h2{margin:0 0 6px;font-size:15px;color:#063c30}
    .pv-card p{margin:0 0 12px;color:#718096;font-size:12px}
    .pv-table{width:100%;border-collapse:collapse;font-size:13px}
    .pv-table th{padding:9px;background:#f5faf8;color:#52665f;text-align:left;font-size:11px;text-transform:uppercase}
    .pv-table td{padding:9px;border-bottom:1px solid #edf1f4;color:#3b4b59;vertical-align:top}
    .pv-tags span{display:inline-block;margin:0 6px 6px 0;padding:5px 10px;border-radius:999px;background:#e9fbf3;color:#075b46;font-size:12px}
    .pv-tags.ignored span{background:#fff6df;color:#865812}
    .pv-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
</style>
@endsection

@section('content')
@php $c = $result['counts']; $importable = $c['create'] + $c['update']; @endphp

@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="pv-grid">
    <div class="pv-stat"><strong>{{ number_format($c['total']) }}</strong><span>Rows in file</span></div>
    <div class="pv-stat good"><strong>{{ number_format($c['create']) }}</strong><span>New children to add</span></div>
    <div class="pv-stat good"><strong>{{ number_format($c['update']) }}</strong><span>Existing to update</span></div>
    <div class="pv-stat"><strong>{{ number_format($c['skip']) }}</strong><span>Existing, skipped</span></div>
    <div class="pv-stat bad"><strong>{{ number_format($c['error']) }}</strong><span>Rows with errors (not imported)</span></div>
    <div class="pv-stat"><strong>{{ number_format($c['warnings']) }}</strong><span>Warnings (value left blank)</span></div>
</div>

<div class="pv-card">
    <h2>Columns</h2>
    <p>These columns were recognised and will be imported:</p>
    <div class="pv-tags">@foreach($result['recognised'] as $col)<span>{{ $col }}</span>@endforeach</div>
    @if(count($result['ignored']))
        <p style="margin-top:10px">These columns are not used by the system and will be ignored:</p>
        <div class="pv-tags ignored">@foreach($result['ignored'] as $col)<span>{{ $col }}</span>@endforeach</div>
    @endif
</div>

@php $problems = collect($result['rows'])->filter(fn ($r) => $r['errors'] || $r['warnings']); @endphp
@if($problems->isNotEmpty())
    <div class="pv-card">
        <h2>Problems found</h2>
        <p>Rows with errors are skipped; everything else is still imported. Showing the first 100 of {{ number_format($problems->count()) }} rows.</p>
        <div style="overflow-x:auto">
        <table class="pv-table">
            <thead><tr><th>Line</th><th>Child ID</th><th>Name</th><th>Problem</th></tr></thead>
            <tbody>
            @foreach($problems->take(100) as $row)
                <tr>
                    <td>{{ $row['line'] }}</td>
                    <td>{{ $row['code'] ?: '-' }}</td>
                    <td>{{ $row['name'] ?: '-' }}</td>
                    <td>
                        @foreach($row['errors'] as $problem)<div style="color:#b42318">✕ {{ $problem }}</div>@endforeach
                        @foreach($row['warnings'] as $problem)<div style="color:#865812">⚠ {{ $problem }}</div>@endforeach
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <p style="margin-top:12px"><a href="{{ route('children.import.errors', $token) }}" class="btn btn-secondary">⬇ Download full problem list (CSV)</a></p>
    </div>
@endif

@php $sample = collect($result['rows'])->where('action', 'create')->take(10); @endphp
@if($sample->isNotEmpty())
    <div class="pv-card">
        <h2>Sample of children that will be added</h2>
        <p>The first 10 new children.</p>
        <div style="overflow-x:auto">
        <table class="pv-table">
            <thead><tr><th>Child ID</th><th>Name</th><th>GN Division</th><th>Phone</th><th>WhatsApp</th></tr></thead>
            <tbody>
            @foreach($sample as $row)
                <tr>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['child']['gn_division'] ?? '-' }}</td>
                    <td>{{ $row['guardian']['phone'] ?? '-' }}</td>
                    <td>{{ $row['guardian']['alternate_phone'] ?? '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
@endif

<div class="pv-actions">
    <a href="{{ route('children.import') }}" class="btn btn-secondary">Cancel</a>

    @if($importable > 0)
        <form method="POST" action="{{ route('children.import.confirm', $token) }}" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Importing…';">
            @csrf
            <button type="submit" class="btn btn-primary">Import {{ number_format($importable) }} {{ $importable === 1 ? 'child' : 'children' }}</button>
        </form>
    @else
        <span style="color:#b42318;font-size:13px">Nothing can be imported. Fix the problems and upload the file again.</span>
    @endif
</div>
@endsection