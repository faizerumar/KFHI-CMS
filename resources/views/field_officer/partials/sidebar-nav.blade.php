<a class="officer-brand" href="{{ route('field_officer.dashboard') }}">
    <img src="{{ asset('images/logo.png') }}" alt="KFHI logo">
    <span><strong>KFHI CHILD</strong><small>MANAGEMENT SYSTEM</small></span>
</a>

<div class="officer-nav-title">WORKSPACE</div>

<a href="{{ route('field_officer.dashboard') }}"
   class="officer-nav-link {{ request()->routeIs('field_officer.dashboard') ? 'active' : '' }}"><span class="officer-nav-icon" aria-hidden="true">▦</span>Dashboard</a>

<div class="officer-nav-title">FIELD WORK</div>
<a href="{{ route('field_officer.dashboard') }}#assignments" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">☷</span>My Assignments</a>
<a href="{{ route('field_officer.dashboard') }}#visits" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">⌖</span>Field Visits</a>
<a href="{{ route('field_officer.dashboard') }}#follow-ups" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">♡</span>Follow-ups</a>
<a href="{{ route('field_officer.dashboard') }}#children" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">♟</span>Children & Households</a>

<div class="officer-nav-title">REPORTS</div>
<a href="{{ route('field_officer.dashboard') }}#work-summary" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">⌁</span>My Work Summary</a>

<div class="officer-nav-title">IDENTIFICATION</div>
<a href="{{ route('child_officer.qr.scan') }}" class="officer-nav-link"><span class="officer-nav-icon" aria-hidden="true">⌕</span>Scan QR</a>

<div class="officer-sidebar-bottom">
    <div class="officer-user-card">
        <span class="officer-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <span><strong>{{ auth()->user()->name }}</strong><small>Field Officer · Field team</small></span>
    </div>
    <p class="officer-sidebar-caption">Child Management System</p>
    <form action="{{ route('logout') }}" method="POST" class="officer-logout-form">
        @csrf
        <button type="submit" class="officer-nav-link officer-logout">Log out</button>
    </form>
</div>
