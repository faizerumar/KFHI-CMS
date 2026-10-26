<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Child Reports | KFHI-CMS</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; background:#f3f7f4; color:#26352c; font-family:Arial,sans-serif; }
        .topbar { background:#fff; border-bottom:1px solid #dce7df; padding:16px max(22px,calc((100% - 1200px)/2)); display:flex; justify-content:space-between; align-items:center; }
        .brand { font-size:18px; font-weight:700; color:#276b43; }
        a { color:#276b43; text-decoration:none; }
        main { width:min(1200px,94%); margin:28px auto 55px; }
        h1 { margin:0; font-size:27px; }
        .intro { color:#6b7b70; margin:7px 0 22px; }
        .stats { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:13px; margin-bottom:20px; }
        .stat,.panel { background:#fff; border:1px solid #e0e9e3; border-radius:12px; box-shadow:0 3px 12px #193e2510; }
        .stat { padding:16px; }
        .stat-label { color:#6b7b70; font-size:12px; }
        .stat-value { color:#276b43; font-size:24px; font-weight:700; margin-top:7px; }
        .panel { padding:20px; }
        .filters { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
        .field { display:flex; flex-direction:column; gap:6px; }
        label { color:#53645a; font-weight:600; font-size:13px; }
        input,select { width:100%; border:1px solid #cedbd1; border-radius:8px; padding:10px; background:white; color:#26352c; font:inherit; }
        .filter-actions { display:flex; gap:9px; align-items:end; }
        .button { display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:8px; padding:10px 14px; color:#fff; background:#2d7749; font-weight:700; cursor:pointer; white-space:nowrap; }
        .button:hover { background:#235f3a; }
        .button.light { background:#e8f2eb; color:#276b43; }
        .button.export { background:#276b43; }
        .table-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin:22px 0 12px; }
        .table-heading h2 { font-size:18px; margin:0; }
        .count { color:#718077; font-size:13px; }
        .table-wrap { overflow:auto; background:#fff; border:1px solid #e0e9e3; border-radius:12px; }
        table { width:100%; border-collapse:collapse; min-width:1040px; }
        th,td { padding:12px 13px; border-bottom:1px solid #e8eee9; text-align:left; vertical-align:top; font-size:13px; }
        th { background:#f8fbf9; color:#5d6d63; font-size:11px; text-transform:uppercase; letter-spacing:.04em; }
        tr:last-child td { border-bottom:0; }
        .child-name { color:#263b2d; font-weight:700; }
        .sub { margin-top:4px; color:#718077; font-size:12px; }
        .pill { display:inline-block; padding:4px 8px; border-radius:20px; background:#eef2ef; color:#52645a; font-size:11px; font-weight:700; }
        .pill.active { background:#e9f5ec; color:#337449; }
        .pill.inactive,.pill.alert { background:#fff0ed; color:#a13f34; }
        .empty { padding:30px; text-align:center; color:#718077; }
        .pagination { margin-top:17px; }
        .bottom-actions { display:flex; gap:8px; }
        @media(max-width:900px) { .stats { grid-template-columns:repeat(3,minmax(0,1fr)); } .filters { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:560px) { .topbar { padding:14px 4%; } .stats,.filters { grid-template-columns:1fr 1fr; } .filter-actions { grid-column:1/-1; } .table-heading { align-items:flex-start; flex-direction:column; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="officer-app-shell">
<aside class="officer-sidebar">@include('child_officer.partials.sidebar-nav')</aside>
<div class="officer-main-shell">
<header class="topbar">
    <div class="brand">KFHI-CMS · Child Reports</div>
    <a href="{{ route('child_officer.dashboard') }}">← Dashboard</a>
</header>
<main>
    <h1>Child Reports</h1>
    <p class="intro">Review child registration, education, location, and follow-up needs.</p>

    <section class="stats" aria-label="Filtered child report summary">
        <div class="stat"><div class="stat-label">Children in report</div><div class="stat-value">{{ number_format($stats['total']) }}</div></div>
        <div class="stat"><div class="stat-label">Active</div><div class="stat-value">{{ number_format($stats['active']) }}</div></div>
        <div class="stat"><div class="stat-label">Inactive</div><div class="stat-value">{{ number_format($stats['inactive']) }}</div></div>
        <div class="stat"><div class="stat-label">With overdue follow-ups</div><div class="stat-value">{{ number_format($stats['overdue']) }}</div></div>
        <div class="stat"><div class="stat-label">Missing school, district, or guardian</div><div class="stat-value">{{ number_format($stats['missing']) }}</div></div>
    </section>

    <section class="panel">
        <form method="GET" action="{{ route('child_officer.reports.index') }}" class="filters">
            <div class="field"><label for="search">Search child</label><input id="search" type="search" name="search" value="{{ request('search') }}" placeholder="Name or child code"></div>
            <div class="field"><label for="district">District</label><select id="district" name="district"><option value="">All districts</option>@foreach($districts as $district)<option value="{{ $district }}" @selected(request('district') === $district)>{{ $district }}</option>@endforeach</select></div>
            <div class="field"><label for="school">School</label><select id="school" name="school"><option value="">All schools</option>@foreach($schools as $school)<option value="{{ $school }}" @selected(request('school') === $school)>{{ $school }}</option>@endforeach</select></div>
            <div class="field"><label for="gn_division">GN Division</label><select id="gn_division" name="gn_division"><option value="">All GN divisions</option>@foreach($gnDivisions as $division)<option value="{{ $division }}" @selected(request('gn_division') === $division)>{{ $division }}</option>@endforeach</select></div>
            <div class="field"><label for="school_grade">Grade</label><select id="school_grade" name="grade"><option value="">All grades</option>@foreach($grades as $grade)<option value="{{ $grade }}" @selected(request('grade') === $grade)>{{ $grade }}</option>@endforeach</select></div>
            <div class="field"><label for="gender">Gender</label><select id="gender" name="gender"><option value="">All</option>@foreach($genders as $gender)<option value="{{ $gender }}" @selected(request('gender') === $gender)>{{ ucfirst($gender) }}</option>@endforeach</select></div>
            <div class="field"><label for="status">Registration status</label><select id="status" name="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></div>
            <div class="field"><label for="min_age">Minimum age</label><input id="min_age" type="number" min="0" max="25" name="min_age" value="{{ request('min_age') }}"></div>
            <div class="field"><label for="max_age">Maximum age</label><input id="max_age" type="number" min="0" max="25" name="max_age" value="{{ request('max_age') }}"></div>
            <div class="field"><label for="follow_up">Follow-up</label><select id="follow_up" name="follow_up"><option value="">Any</option><option value="overdue" @selected(request('follow_up') === 'overdue')>Overdue</option><option value="upcoming" @selected(request('follow_up') === 'upcoming')>Upcoming</option></select></div>
            <div class="filter-actions"><button class="button" type="submit">Apply filters</button><a class="button light" href="{{ route('child_officer.reports.index') }}">Clear</a></div>
        </form>
    </section>

    <div class="table-heading">
        <div><h2>Children</h2><div class="count">{{ number_format($children->total()) }} matching records</div></div>
        <form method="GET" action="{{ route('child_officer.reports.export') }}" class="bottom-actions">
            @foreach(request()->only(['search','district','school','gn_division','gender','status','grade','min_age','max_age','follow_up']) as $key => $value)
                @if($value !== null && $value !== '')<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
            @endforeach
            <button class="button export" type="submit">Export CSV</button>
        </form>
    </div>

    <div class="table-wrap">
        @if($children->isEmpty())
            <div class="empty">No children match the selected filters.</div>
        @else
            <table>
                <thead><tr><th>Child</th><th>Age / Gender</th><th>Education</th><th>Location</th><th>Guardians</th><th>Follow-ups</th><th>Status</th><th>Profile</th></tr></thead>
                <tbody>
                @foreach($children as $child)
                    <tr>
                        <td><div class="child-name">{{ trim(implode(' ', array_filter([$child->first_name, $child->middle_name, $child->last_name]))) }}</div><div class="sub">{{ $child->child_code }}</div></td>
                        <td>{{ $child->date_of_birth?->age !== null ? $child->date_of_birth->age . ' years' : 'Age unavailable' }}<div class="sub">{{ $child->gender ? ucfirst($child->gender) : 'Gender unavailable' }}</div></td>
                        <td>{{ $child->school_name ?: 'School not recorded' }}<div class="sub">{{ $child->grade ?: 'Grade not recorded' }}</div></td>
                        <td>{{ $child->district ?: 'District not recorded' }}<div class="sub">{{ $child->gn_division ?: 'GN division not recorded' }}</div></td>
                        <td>{{ $child->guardians_count }}</td>
                        <td>
                            @if($child->overdue_follow_ups_count)<span class="pill alert">{{ $child->overdue_follow_ups_count }} overdue</span>@endif
                            @if($child->upcoming_follow_ups_count)<span class="pill">{{ $child->upcoming_follow_ups_count }} upcoming</span>@endif
                            @if(!$child->overdue_follow_ups_count && !$child->upcoming_follow_ups_count)<span class="sub">None due</span>@endif
                        </td>
                        <td><span class="pill {{ $child->status }}">{{ ucfirst($child->status) }}</span></td>
                        <td><a class="button light" href="{{ route('child_officer.children.show', $child) }}">View child</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <div class="pagination">{{ $children->links() }}</div>
</main>
</div>
</div>
</body>
</html>
