<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enumerator Dashboard | KFHI CMS</title>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f2f7f3;color:#183d2a;font-family:Arial,sans-serif}.shell{min-height:100vh;display:grid;grid-template-columns:240px minmax(0,1fr)}.sidebar{background:#fff;border-right:1px solid #dce8df;padding:26px 19px}.brand{display:block;color:#176b39;font-size:20px;font-weight:700;text-decoration:none}.brand-subtitle{color:#738678;font-size:13px;margin:7px 8px 28px}.side-nav{display:grid;gap:7px}.side-nav a{padding:12px;border-radius:9px;color:#486451;text-decoration:none}.side-nav a.active,.side-nav a:hover{background:#e8f4e9;color:#176b39}.logout-button{margin-top:25px;width:100%;padding:11px;border:0;border-radius:8px;background:#fbeaea;color:#a73535;cursor:pointer;font:inherit}.main{width:min(1440px,100%);margin:auto;padding:30px 38px 52px}.header{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:24px 27px;background:linear-gradient(120deg,#e8f4e9,#fff 72%);border:1px solid #dce8df;border-radius:16px}.header h1{font-size:26px;margin:0 0 7px;letter-spacing:-.3px}.muted{color:#75877b;font-size:14px}.profile{text-align:right;padding:11px 15px;background:#fff;border:1px solid #dce8df;border-radius:11px}.profile strong,.profile span{display:block}.profile span{margin-top:4px;color:#75877b;font-size:13px}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:20px 0}.card,.panel{background:#fff;border:1px solid #dce8df;border-radius:14px}.card{padding:19px 20px;transition:transform .15s ease,box-shadow .15s ease}.card:hover,.event:hover{transform:translateY(-2px);box-shadow:0 9px 22px #1a4b2b0d}.number{font-size:29px;font-weight:700;color:#176b39}.label{color:#75877b;font-size:13px;margin-top:5px}.panel{padding:21px;margin:18px 0}.panel h2{font-size:19px;margin:0 0 15px}.empty{padding:18px;border:1px dashed #c8d8cc;border-radius:10px;color:#718176;background:#fbfdfb}.event{padding:19px;border:1px solid #dce8df;border-radius:12px;margin-top:12px;transition:transform .15s ease,box-shadow .15s ease}.event h3{margin:0 0 11px;font-size:17px}.event-meta{display:flex;flex-wrap:wrap;gap:9px 16px;color:#66796c;font-size:14px}.pills{display:flex;flex-wrap:wrap;gap:8px;margin:13px 0}.pill{border-radius:20px;background:#edf6ef;color:#267044;padding:6px 10px;font-size:12px}.actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:15px}.button{display:inline-flex;align-items:center;justify-content:center;background:#287843;color:white;text-decoration:none;padding:10px 14px;border:0;border-radius:8px;cursor:pointer;font:inherit;font-size:13px;font-weight:600}.button:hover{background:#206538}.button.secondary{background:#eaf3ec;color:#23653b}.button.secondary:hover{background:#dcecdf}.hint{color:#718176;font-size:13px;margin:12px 0}.section-caption{font-size:13px;color:#75877b;margin:-8px 0 15px}@media(max-width:950px){.shell{grid-template-columns:210px minmax(0,1fr)}.main{padding:24px 22px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:680px){.shell{grid-template-columns:1fr}.sidebar{border-right:0;border-bottom:1px solid #dce8df;padding:16px}.brand-subtitle{margin:5px 8px 13px}.side-nav{display:flex;flex-wrap:wrap}.side-nav a{padding:9px 10px}.logout-button{margin-top:12px}.main{padding:18px 14px 36px}.header{padding:18px;align-items:flex-start}.header h1{font-size:22px}.profile{padding:8px 10px;font-size:13px}.stats{gap:10px}.card{padding:15px}.number{font-size:25px}.panel{padding:17px}.event-meta{display:grid;gap:6px}}@media(max-width:420px){.header{display:block}.profile{display:inline-block;text-align:left;margin-top:14px}.stats{grid-template-columns:1fr 1fr}.label{font-size:12px}}
    </style>
    <style>
        body{background:#f7f9fc}.sidebar{background:#063c30;border-right:1px solid rgba(255,255,255,.12);color:#d8eee6}.brand{color:#fff}.brand-subtitle{color:#8ab8a9}.side-nav a{color:#b9d8ce}.side-nav a.active,.side-nav a:hover{background:#0a684f;color:#fff}.logout-button{background:rgba(255,255,255,.07);color:#d1e7de}.logout-button:hover{background:rgba(255,255,255,.14)}
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="shell">
    <aside class="sidebar">@include('enumerator.partials.sidebar')</aside>
    <main class="main">
        <header class="header">
            <div><h1>Welcome, {{ auth()->user()->name }}</h1><div class="muted">{{ now()->format('l, F j, Y') }}</div></div>
            <div class="profile"><strong>{{ auth()->user()->name }}</strong><span>Enumerator</span></div>
        </header>

        <section class="stats" aria-label="Work summary">
            <div class="card"><div class="number">{{ $stats['assigned_events'] }}</div><div class="label">Assigned events</div></div>
            <div class="card"><div class="number">{{ $stats['upcoming_events'] }}</div><div class="label">Upcoming events</div></div>
            <div class="card"><div class="number">{{ $stats['attendance'] }}</div><div class="label">Attendance records submitted</div></div>
            <div class="card"><div class="number">{{ $stats['questionnaires'] }}</div><div class="label">Questionnaire submissions</div></div>
        </section>

        <section class="panel">
            <h2>Today’s events</h2>
            <p class="section-caption">Events scheduled for today.</p>
            @forelse($todayEvents as $event)
                <article class="event">
                    <h3>{{ $event->title }}</h3>
                    <div class="event-meta"><span>{{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('g:i A') : 'Time not set' }}</span><span>{{ $event->location ?: 'Location not set' }}</span></div>
                    @if($event->enable_attendance)<div class="actions"><a class="button" href="{{ route('enumerator.events.attendance', $event) }}">Record attendance</a></div>@endif
                </article>
            @empty
                <div class="empty">You have no events scheduled for today.</div>
            @endforelse
        </section>

        <section class="panel">
            <h2>My assigned events</h2>
            <p class="section-caption">Event details and tools assigned to your account.</p>
            @forelse($events as $event)
                <article class="event">
                    <h3>{{ $event->title }}</h3>
                    <div class="event-meta">
                        <span>{{ $event->description ?: $event->event_code }}</span>
                        <span>{{ $event->event_date?->format('M j, Y') }}{{ $event->start_time ? ' · '.\Carbon\Carbon::parse($event->start_time)->format('g:i A') : '' }}</span>
                        <span>{{ $event->location ?: 'Location not set' }}</span>
                    </div>
                    <div class="pills"><span class="pill">{{ ucfirst($event->status) }}</span>@if($event->enable_attendance)<span class="pill">Attendance enabled</span>@endif @if($event->enable_questionnaires)<span class="pill">Questionnaires enabled</span>@endif</div>
                    <div class="actions">
                        @if($event->enable_attendance)<a class="button" href="{{ route('enumerator.events.attendance', $event) }}">Record attendance</a>@endif
                        @if($event->enable_questionnaires)<a class="button secondary" href="{{ route('enumerator.submissions') }}">View my submissions</a>@endif
                        @if($event->enable_questionnaires && $event->questionnaires->isNotEmpty())<a class="button secondary" href="{{ route('child_officer.qr.scan') }}">Scan child QR code</a>@endif
                    </div>
                    @if($event->enable_questionnaires && $event->questionnaires->isNotEmpty())<p class="hint">Published questionnaires can be completed after scanning a child’s QR code.</p>@endif
                </article>
            @empty
                <div class="empty">No events are assigned yet. Ask an administrator for an event invitation link.</div>
            @endforelse
        </section>
    </main>
</div>
</body>
</html>
