<a class="officer-brand" href="{{ route('enumerator.dashboard') }}">KFHI-CMS</a>
<div class="officer-nav-title">ENUMERATOR WORKSPACE</div>
<nav class="side-nav" aria-label="Enumerator navigation">
    <a class="officer-nav-link {{ request()->routeIs('enumerator.dashboard') ? 'active' : '' }}" href="{{ route('enumerator.dashboard') }}">Dashboard</a>
    <a class="officer-nav-link {{ request()->routeIs('enumerator.submissions') ? 'active' : '' }}" href="{{ route('enumerator.submissions') }}">My Submissions</a>
    @isset($event)<a class="officer-nav-link {{ request()->routeIs('enumerator.events.attendance') ? 'active' : '' }}" href="{{ route('enumerator.events.attendance', $event) }}">Event Attendance</a>@endisset
    <a class="officer-nav-link {{ request()->routeIs('child_officer.qr.scan') ? 'active' : '' }}" href="{{ route('child_officer.qr.scan') }}">Scan Child QR</a>
</nav>
<div class="officer-account"><span>Signed in as</span><strong>{{ auth()->user()->name }}</strong></div>
<form action="{{ route('logout') }}" method="POST" class="officer-logout-form">@csrf<button class="officer-nav-link officer-logout" type="submit">Log out</button></form>
