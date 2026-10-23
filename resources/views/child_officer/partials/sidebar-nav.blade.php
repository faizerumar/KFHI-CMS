<a class="officer-brand" href="{{ route('child_officer.dashboard') }}">
    <img src="{{ asset('images/logo.png') }}" alt="KFHI logo">
    <span><strong>KFHI CHILD</strong><small>MANAGEMENT SYSTEM</small></span>
</a>

<div class="officer-nav-title">WORKSPACE</div>

<a href="{{ route('child_officer.dashboard') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.dashboard') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">▦</span>Dashboard
</a>

<a href="{{ route('child_officer.children.index') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.children.index', 'child_officer.children.show', 'child_officer.children.edit') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">♟</span>Children
</a>
<a href="{{ route('child_officer.children.create') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.children.create', 'child_officer.children.store') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">＋</span>Register Child
</a>
<a href="{{ route('child_officer.guardians.create') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.guardians.*') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">♡</span>Guardians
</a>

<div class="officer-nav-title">IDENTIFICATION</div>
<a href="{{ route('child_officer.qr.scan') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.qr.scan') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">⌕</span>Scan QR
</a>
<a href="{{ route('child_officer.children.index') }}" class="officer-nav-link">
    <span class="officer-nav-icon" aria-hidden="true">▣</span>Digital IDs
</a>

<div class="officer-nav-title">ACTIVITIES</div>
<a href="{{ route('child_officer.follow-ups.index') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.follow-ups.*') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">☷</span>Follow-ups
</a>

<div class="officer-nav-title">REPORTS</div>
<a href="{{ route('child_officer.reports.index') }}"
   class="officer-nav-link {{ request()->routeIs('child_officer.reports.*') ? 'active' : '' }}">
    <span class="officer-nav-icon" aria-hidden="true">⌁</span>Child Reports
</a>

<div class="officer-sidebar-bottom">
    <div class="officer-user-card">
        <span class="officer-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <span><strong>{{ auth()->user()->name }}</strong><small>Child Officer · Management team</small></span>
    </div>
    <p class="officer-sidebar-caption">Child Management System</p>
    <form action="{{ route('logout') }}" method="POST" class="officer-logout-form">
        @csrf
        <button type="submit" class="officer-nav-link officer-logout">Log out</button>
    </form>
</div>
