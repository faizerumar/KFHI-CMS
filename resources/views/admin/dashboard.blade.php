<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KFHI-CMS | Admin Dashboard</title>
    <style>
        :root{--forest:#063c30;--forest-2:#075b46;--green:#07835e;--mint:#36c99a;--ink:#142336;--muted:#718096;--line:#e3e9ee;--canvas:#f7f9fc;--white:#fff}*{box-sizing:border-box}body{margin:0;background:var(--canvas);color:var(--ink);font-family:Arial,Helvetica,sans-serif}.layout{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;z-index:5;display:flex;flex-direction:column;width:260px;padding:18px;background:var(--forest);color:#d8eee6}.brand{display:flex;align-items:center;gap:11px;padding:0 6px 17px;border-bottom:1px solid #ffffff1f}.brand img{width:38px;height:38px;object-fit:contain}.brand h2{margin:0;color:#fff;font-size:14px;line-height:1.25;letter-spacing:.05em}.brand p{margin:3px 0 0;color:#6cdbb0;font-size:10px;font-weight:700;letter-spacing:.06em}.nav{margin-top:27px}.nav-title{margin:0 10px 10px;color:#55cba1;font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.nav a{display:flex;align-items:center;gap:11px;margin:3px 0;padding:11px 12px;border-radius:10px;color:#b9d8ce;text-decoration:none;font-size:13px;font-weight:600;transition:background .15s,color .15s}.nav a .nav-icon{display:grid;width:22px;height:22px;place-items:center;border-radius:7px;background:#ffffff12;color:#8be0bd;font-size:13px}.nav a:hover,.nav a.active{background:#0a684f;color:#fff}.nav a.active .nav-icon,.nav a:hover .nav-icon{background:#ffffff1c;color:#fff}.nav .nav-title.system-title{margin-top:25px}.sidebar-bottom{margin-top:auto}.sidebar-user{display:flex;align-items:center;gap:10px;padding:12px;border:1px solid #ffffff1c;border-radius:13px;background:#ffffff0a}.avatar{display:grid;width:35px;height:35px;flex:0 0 35px;place-items:center;border-radius:50%;background:#07835e;color:#fff;font-size:12px;font-weight:700}.sidebar-user strong,.sidebar-user small{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.sidebar-user strong{color:#fff;font-size:12px}.sidebar-user small{margin-top:3px;color:#8ab8a9;font-size:10px}.sidebar-caption{margin:14px 4px 0;color:#7da89a;font-size:10px}.logout-form{margin-top:12px}.logout-button{width:100%;padding:10px;border:1px solid #ffffff20;border-radius:9px;background:#ffffff0c;color:#d1e7de;font-size:12px;font-weight:600;cursor:pointer}.logout-button:hover{background:#ffffff18}.main{min-height:100vh;margin-left:260px;padding:0 34px 42px}.topbar{display:flex;min-height:66px;align-items:center;justify-content:space-between;gap:15px;margin-bottom:22px;border-bottom:1px solid var(--line)}.crumb{color:#8b98a9;font-size:11px}.topbar h1{margin:3px 0 0;color:#152336;font-size:17px}.topbar-right{display:flex;align-items:center;gap:12px}.system-pill{padding:8px 11px;border-radius:20px;background:#eaf9f3;color:#197859;font-size:10px;font-weight:700}.system-pill:before{content:"";display:inline-block;width:7px;height:7px;margin-right:7px;border-radius:50%;background:#18ad7e}.user-chip{display:grid;width:34px;height:34px;place-items:center;border-radius:50%;background:#d7f5e9;color:#137454;font-size:12px;font-weight:700}.hero{position:relative;display:flex;min-height:150px;align-items:center;justify-content:space-between;gap:25px;overflow:hidden;margin-bottom:22px;padding:26px 32px;border-radius:23px;background:linear-gradient(110deg,#07533f 0%,#08725a 68%,#168875 100%);color:#fff;box-shadow:0 12px 24px #07533f20}.hero:after{position:absolute;right:40px;top:-80px;width:260px;height:260px;border:30px solid #ffffff08;border-radius:50%;content:""}.hero-copy,.hero-date{position:relative;z-index:1}.eyebrow{margin-bottom:10px;color:#a1ead0;font-size:12px;font-weight:700}.hero h2{margin:0;font-size:clamp(22px,3vw,28px);letter-spacing:-.03em}.hero p{margin:9px 0 0;color:#d2ece3;font-size:12px}.hero-date{min-width:175px;padding:12px 15px;border:1px solid #ffffff30;border-radius:13px;background:#ffffff12}.hero-date small,.hero-date strong{display:block}.hero-date small{margin-bottom:5px;color:#a6dfce;font-size:10px}.hero-date strong{font-size:12px}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:20px}.stat-card{min-height:139px;padding:17px 18px;border:1px solid var(--line);border-radius:15px;background:var(--white);box-shadow:0 2px 5px #14233606}.stat-top{display:flex;align-items:center;justify-content:space-between}.stat-icon{display:grid;width:37px;height:37px;place-items:center;border-radius:11px;font-size:17px}.tone-green{background:#e9fbf3;color:#087a56}.tone-gold{background:#fff6df;color:#ac5e0b}.tone-blue{background:#eaf6ff;color:#12618b}.tone-purple{background:#f3edff;color:#7137b4}.stat-tag{padding:5px 8px;border-radius:20px;background:#f3f6f9;color:#68788c;font-size:9px;font-weight:700}.stat-number{margin-top:14px;color:#111d2d;font-size:25px;font-weight:800;letter-spacing:-.04em}.stat-label{margin-top:4px;color:#718096;font-size:11px}.content-grid{display:grid;grid-template-columns:minmax(250px,.85fr) minmax(0,1.75fr);gap:17px;margin-bottom:20px}.card{min-width:0;padding:21px;border:1px solid var(--line);border-radius:16px;background:#fff;box-shadow:0 2px 5px #14233605}.card-header{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:15px}.card-header h2{margin:0;font-size:14px}.card-header p{margin:5px 0 0;color:#8190a2;font-size:11px}.count-tag{padding:5px 8px;border-radius:8px;background:#f2f5f8;color:#607085;font-size:9px}.empty-messages{display:grid;min-height:174px;place-content:center;text-align:center;border:1px dashed #dce4eb;border-radius:12px;background:#fafbfd;color:#8794a6}.empty-icon{margin-bottom:9px;color:#9aa8b9;font-size:22px}.empty-messages strong{color:#46556a;font-size:12px}.empty-messages span{margin-top:5px;font-size:10px}.activity{padding:11px 0;border-bottom:1px solid #edf0f3}.activity:last-child{border-bottom:0}.activity strong{color:#2b3b50;font-size:11px}.activity p{margin:4px 0 0;color:#8491a1;font-size:10px;line-height:1.5}.quick-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.quick-action{display:flex;min-height:61px;align-items:center;gap:10px;padding:10px;border:1px solid #e4e9ee;border-radius:11px;background:#fff;color:#243448;text-decoration:none;transition:border-color .15s,transform .15s}.quick-action:hover{transform:translateY(-1px);border-color:#b8dfcf}.quick-icon{display:grid;width:36px;height:36px;flex:0 0 36px;place-items:center;border-radius:10px;font-size:16px}.quick-action strong,.quick-action small{display:block}.quick-action strong{font-size:10px}.quick-action small{margin-top:4px;color:#8290a0;font-size:9px}.chart-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px;margin-bottom:20px}.chart-card{min-height:270px}.chart-body{display:flex;min-height:190px;align-items:center;justify-content:center;gap:28px}.donut{position:relative;display:grid;width:148px;height:148px;flex:0 0 148px;place-items:center;border-radius:50%;background:conic-gradient(#07835e 0 var(--active-share),#f6bd38 var(--active-share) 100%)}.donut:after{width:88px;height:88px;border-radius:50%;background:#fff;content:""}.donut-center{position:absolute;z-index:1;text-align:center}.donut-center strong,.donut-center span{display:block}.donut-center strong{font-size:22px}.donut-center span{margin-top:3px;color:#8793a2;font-size:9px}.legend{display:grid;gap:12px}.legend-item{display:flex;align-items:center;gap:7px;color:#657488;font-size:10px}.legend-dot{width:8px;height:8px;border-radius:50%}.bar-chart{display:grid;height:180px;grid-template-columns:repeat(6,minmax(0,1fr));align-items:end;gap:14px;padding:15px 4px 0;border-bottom:1px solid #e8edf1}.bar-item{display:flex;height:100%;flex-direction:column;align-items:center;justify-content:end;gap:7px}.bar-count{color:#7c8a9b;font-size:9px}.bar{width:min(28px,70%);min-height:3px;border-radius:6px 6px 0 0;background:linear-gradient(180deg,#0a9a70,#087452)}.bar-label{color:#7c8a9b;font-size:9px}.upcoming{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px}.upcoming-item{padding:12px;border:1px solid #e6ebef;border-radius:11px}.upcoming-item strong{display:block;color:#33445a;font-size:11px}.upcoming-item span{display:block;margin-top:5px;color:#8190a0;font-size:10px}.notice{margin-top:14px;padding:11px 13px;border-left:3px solid #e7a52a;border-radius:8px;background:#fff8e9;color:#865812;font-size:11px;line-height:1.5}.notice a{color:#85530c;font-weight:700}.view-link{color:#087957;text-decoration:none;font-size:10px;font-weight:700}.view-link:hover{text-decoration:underline}@media(max-width:1100px){.sidebar{width:230px}.main{margin-left:230px;padding-right:22px;padding-left:22px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.content-grid{grid-template-columns:1fr}.quick-actions{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:720px){.sidebar{position:relative;width:100%;min-height:auto;padding:13px}.brand{padding-bottom:10px}.brand img{width:32px;height:32px}.nav{display:flex;flex-wrap:wrap;gap:4px;margin-top:10px}.nav-title{width:100%;margin:8px}.nav a{margin:0;padding:8px 10px;font-size:11px}.sidebar-bottom{display:none}.main{margin:0;padding:0 14px 28px}.topbar{min-height:58px;margin-bottom:14px}.hero{min-height:140px;align-items:flex-start;padding:21px;flex-direction:column}.hero-date{min-width:0;padding:8px 10px}.hero-date small{display:inline;margin:0 6px 0 0}.hero-date strong{display:inline}.stats{gap:9px;margin-bottom:14px}.stat-card{min-height:124px;padding:13px}.stat-number{font-size:22px}.content-grid,.chart-grid{grid-template-columns:1fr;gap:12px}.card{padding:16px}.chart-body{gap:18px}}@media(max-width:420px){.stats{grid-template-columns:1fr 1fr}.quick-actions{grid-template-columns:1fr}.topbar-right .system-pill{display:none}.donut{width:125px;height:125px;flex-basis:125px}.donut:after{width:74px;height:74px}}

        /* ===== UI fixes: readability, icons, chart, empty state, layout ===== */
        .stat-icon svg{width:20px;height:20px}
        .quick-icon svg{width:18px;height:18px}
        .stat-label{font-size:12px}
        .stat-tag{font-size:10px}
        .card-header p{font-size:12px}
        .view-link{font-size:12px;line-height:1.4;padding-top:1px}
        .activity strong{font-size:13px}
        .activity p{font-size:12px}
        .quick-action strong{font-size:12px}
        .quick-action small{font-size:11px}
        .empty-messages strong{font-size:13px}
        .empty-messages span{font-size:12px}
        .legend-item{font-size:12px}
        .upcoming-item strong{font-size:12px}
        .upcoming-item span{font-size:11px}
        .content-grid{align-items:start}
        .nav a .nav-icon{width:26px;height:26px;flex-basis:26px;font-size:16px}
        /* chart: subtle gridlines, readable labels, no stray zero bars */
        .bar-chart{--grid:#e8edf1;background-image:repeating-linear-gradient(to top,var(--grid) 0,var(--grid) 1px,transparent 1px,transparent 25%)}
        .bar{min-height:0}
        .bar-count,.bar-label{font-size:11px}
        .bar-item.is-empty .bar-count{opacity:.45}
        /* empty state call-to-action */
        .empty-cta{margin:14px auto 0;padding:9px 16px;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
        /* Keep dashboard navigation identical to the shared admin layout. */
        .sidebar { z-index: 100; overflow-y: auto; }
        .brand { text-align: left; text-decoration: none; }
        .brand h2 { letter-spacing: .7px; }
        .nav-title { font-size: 11px; letter-spacing: 1px; }
        .brand img { margin: 0; }
        .nav a .nav-icon { flex: 0 0 22px; }
        .sidebar-bottom { width: 100%; padding-bottom: 62px; }
        .sidebar-user { padding: 11px; }
        .sidebar-caption { margin-top: 13px; }
        .logout-form { position: absolute; left: 18px; right: 18px; bottom: 20px; margin-top: 0; }
        .logout-button { border: 1px solid rgba(255,255,255,.12); }
        @media (min-width: 901px) and (max-width: 1100px) {
            .sidebar { width: 260px; }
            .main { width: calc(100% - 260px); margin-left: 260px; padding-right: 22px; padding-left: 22px; }
        }
        @media (max-width: 900px) {
            .sidebar { width: 230px; }
            .main { margin-left: 230px; width: calc(100% - 230px); padding-right: 22px; padding-left: 22px; }
        }
        @media (min-width: 651px) and (max-width: 720px) {
            .sidebar { position: fixed; width: 230px; min-height: 0; padding: 18px; }
            .brand { padding: 0 6px 17px; }
            .brand img { width: 38px; height: 38px; }
            .nav { display: block; margin-top: 27px; }
            .nav-title { width: auto; margin: 0 10px 10px; }
            .nav a { margin: 3px 0; padding: 11px 12px; font-size: 13px; }
            .sidebar-bottom { display: block; }
            .main { width: calc(100% - 230px); margin-left: 230px; padding: 20px; }
        }
        @media (max-width: 650px) {
            .sidebar { display: none; }
            .main { width: 100%; margin-left: 0; padding: 0 16px 28px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
<div class="layout">
    @include('admin.partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div><span class="crumb">Workspace / Overview</span><h1>Dashboard</h1></div>
            <div class="topbar-right"><button type="button" class="theme-toggle-btn" onclick="toggleDarkMode()" aria-pressed="false" title="Switch Theme"><span class="theme-toggle-icon">&#9790;</span><span class="theme-toggle-text">Dark</span></button>
           
            <span class="user-chip" aria-label="{{ auth()->user()->name }}">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span></div>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow">Your impact at a glance</div>
                <h2>{{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ auth()->user()->name }}!</h2>
                <p>Here’s your KFHI-CMS overview. Thank you for helping every child thrive.</p>
            </div>
            <div class="hero-date"><small>Today</small><strong>{{ now()->format('l, M j, Y') }}</strong></div>
        </section>

        <section class="stats" aria-label="System summary">
            <article class="stat-card"><div class="stat-top"><span class="stat-icon tone-green"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></span><span class="stat-tag">Children</span></div><div class="stat-number">{{ number_format($totalChildren) }}</div><div class="stat-label">Total children supported · {{ number_format($activeChildrenCount) }} active</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-icon tone-gold"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><span class="stat-tag">Programs</span></div><div class="stat-number">{{ number_format($totalEvents) }}</div><div class="stat-label">Registered events</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-icon tone-blue"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c3 0 5 2 5 5"/></svg></span><span class="stat-tag">Team</span></div><div class="stat-number">{{ number_format($totalUsers) }}</div><div class="stat-label">Staff and officer accounts</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-icon tone-purple"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><span class="stat-tag">Today</span></div><div class="stat-number">{{ number_format($todayAttendance) }}</div><div class="stat-label">Attendance records today</div></article>
        </section>

        <section class="content-grid">
            <article class="card">
                <div class="card-header"><div><h2>Recent children enrolled</h2><p>Latest child records added to the system</p></div><a class="view-link" href="{{ route('children.index') }}">View all →</a></div>
                @forelse($recentChildren as $child)
                    <div class="activity"><strong>{{ $child->first_name }} {{ $child->last_name }} · {{ $child->child_code }}</strong><p>District: {{ $child->district ?: 'Not set' }} · GN: {{ $child->gn_division ?: 'Not set' }} · Grade: {{ $child->grade ?: 'Not set' }}</p></div>
                @empty
                    <div class="empty-messages"><div class="empty-icon">▣</div><strong>No children registered yet</strong><span>New child records will appear here.</span></div>
                @endforelse
                @if($pendingFollowUps > 0 || $highPriorityFollowUps > 0)<div class="notice"><strong>Follow-ups need attention</strong><br>{{ $pendingFollowUps }} pending · {{ $highPriorityFollowUps }} high priority · <a href="{{ route('admin.follow-ups.index') }}">Review follow-ups →</a></div>@endif
            </article>

            <article class="card">
                <div class="card-header"><div><h2>Quick actions</h2><p>Shortcuts to frequently used tools</p></div></div>
                <div class="quick-actions">
                    <a href="{{ route('children.create') }}" class="quick-action"><span class="quick-icon tone-green"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span><span><strong>Add a child</strong><small>Register a child in the system</small></span></a>
                    <a href="{{ route('events.create') }}" class="quick-action"><span class="quick-icon tone-gold"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v4M10 15h4"/></svg></span><span><strong>Create a program</strong><small>Plan an event or support program</small></span></a>
                    <a href="{{ route('admin.follow-ups.index') }}" class="quick-action"><span class="quick-icon tone-blue"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 9h6M9 13h6M9 17h4"/></svg></span><span><strong>Review follow-ups</strong><small>Track open cases and actions</small></span></a>
                    <a href="{{ route('users.create') }}" class="quick-action"><span class="quick-icon tone-purple"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="8" r="4"/><path d="M2 21c0-4 3.5-7 8-7M19 8v6M16 11h6"/></svg></span><span><strong>Add an officer</strong><small>Set up a team member account</small></span></a>
                </div>
            </article>
        </section>

        <section class="card" style="margin-bottom:20px">
    <div class="card-header">
        <div><h2>Enumerator submissions</h2><p>{{ number_format($submissionCount) }} total responses collected through event links</p></div>
        <a class="view-link" href="{{ route('admin.submissions.index') }}">View all →</a>
    </div>
    @forelse($recentSubmissions as $submission)
        <div class="activity">
            <strong>{{ $submission->enumerator_name }} · {{ $submission->questionnaire?->event?->title ?? 'Event' }}</strong>
            <p>{{ $submission->questionnaire?->title }} · {{ $submission->submitted_at?->diffForHumans() }} · <a href="{{ route('admin.submissions.show', $submission) }}">View</a></p>
        </div>
    @empty
        <div class="empty-messages"><strong>No submissions yet</strong><span>Responses from enumerator links will appear here.</span></div>
    @endforelse
</section>

        <section class="chart-grid">
            <article class="card chart-card">
                <div class="card-header"><div><h2>Children by status</h2><p>Current enrollment overview</p></div></div>
                @php($activeShare = $totalChildren > 0 ? round($activeChildrenCount / $totalChildren * 100) : 0)
                <div class="chart-body">
                    <div class="donut" style="--active-share: {{ $activeShare }}%"><div class="donut-center"><strong>{{ number_format($totalChildren) }}</strong><span>children</span></div></div>
                    <div class="legend"><div class="legend-item"><span class="legend-dot" style="background:#07835e"></span>Active <strong>{{ number_format($activeChildrenCount) }}</strong></div><div class="legend-item"><span class="legend-dot" style="background:#f6bd38"></span>Inactive <strong>{{ number_format(max(0, $totalChildren - $activeChildrenCount)) }}</strong></div></div>
                </div>
            </article>

            <article class="card chart-card">
                <div class="card-header"><div><h2>Attendance by month</h2><p>Records for the last six months</p></div></div>
                @php($maxMonthlyAttendance = max(1, $monthlyAttendance->max('count')))
                <div class="bar-chart" aria-label="Monthly attendance totals">
                    @foreach($monthlyAttendance as $month)
                        <div class="bar-item {{ $month['count'] > 0 ? '' : 'is-empty' }}" title="{{ $month['label'] }}: {{ $month['count'] }} records"><span class="bar-count">{{ $month['count'] }}</span>@if($month['count'] > 0)<div class="bar" style="height: {{ max(4, (int) round($month['count'] / $maxMonthlyAttendance * 100)) }}%"></div>@endif<span class="bar-label">{{ $month['label'] }}</span></div>
                    @endforeach
                </div>
            </article>
        </section>

        <section class="card">
            <div class="card-header"><div><h2>Upcoming events</h2><p>What’s coming up in the program calendar</p></div><a class="view-link" href="{{ route('events.index') }}">View events →</a></div>
            @if($upcomingEvents->isEmpty())
                <div class="empty-messages"><strong>No upcoming events</strong><span>Create an event to add it to the calendar.</span><a class="btn btn-primary empty-cta" href="{{ route('events.create') }}">+ Create event</a></div>
            @else
                <div class="upcoming">@foreach($upcomingEvents as $event)<div class="upcoming-item"><strong>{{ $event->title }}</strong><span>{{ $event->event_date?->format('M j, Y') }} · {{ $event->location ?: 'Location not set' }}</span></div>@endforeach</div>
            @endif
        </section>
    </main>
</div>
</body>
</html>