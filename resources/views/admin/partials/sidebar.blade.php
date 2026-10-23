<aside class="sidebar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('images/logo.png') }}" alt="KFHI logo">
        <div><h2>KFHI CHILD</h2><p>MANAGEMENT SYSTEM</p></div>
    </a>

    <nav class="nav" aria-label="Admin navigation">
        <div class="nav-title">Workspace</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">▦</span>Dashboard</a>
        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">♟</span>User Management</a>
        @if(auth()->user()?->role === 'admin')
            <a href="{{ route('admin.enumerator-invites.index') }}" class="{{ request()->routeIs('admin.enumerator-invites.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">↗</span>Enumerator Links</a>
        @endif
        <a href="{{ route('children.index') }}" class="{{ request()->routeIs('children.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">♙</span>Children</a>
        <a href="{{ route('guardians.index') }}" class="{{ request()->routeIs('guardians.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">♡</span>Guardians</a>
        <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">▰</span>Programs & Events</a>
        <a href="{{ route('admin.follow-ups.index') }}" class="{{ request()->routeIs('admin.follow-ups.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">☷</span>Activities</a>

        <div class="nav-title system-title">Insights</div>
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><span class="nav-icon" aria-hidden="true">⌁</span>Reports</a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-user">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }} · Management team</small></span>
        </div>
        <p class="sidebar-caption">Child Management System</p>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">Log out</button>
        </form>
    </div>
</aside>

<style>
    /* The sidebar owns its styling so every admin screen gets one exact component. */
    .sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 100;
        display: flex;
        flex-direction: column;
        width: 260px;
        padding: 18px;
        overflow-y: auto;
        background: #063c30;
        color: #d8eee6;
        box-shadow: 8px 0 24px rgba(6, 60, 48, .12);
    }
    .sidebar .brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 6px 17px;
        border-bottom: 1px solid rgba(255,255,255,.12);
        text-align: left;
        text-decoration: none;
    }
    .sidebar .brand img { width: 38px; height: 38px; margin: 0; object-fit: contain; }
    .sidebar .brand h2 { margin: 0; color: #fff; font-size: 14px; line-height: 1.25; letter-spacing: .7px; }
    .sidebar .brand p { margin: 3px 0 0; color: #6cdbb0; font-size: 10px; font-weight: 700; letter-spacing: .6px; }
    .sidebar .nav { margin-top: 27px; }
    .sidebar .nav-title { margin: 0 10px 10px; color: #55cba1; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .sidebar .nav a {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 3px 0;
        padding: 11px 12px;
        border-radius: 10px;
        color: #b9d8ce;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s ease, color .2s ease;
    }
    .sidebar .nav a .nav-icon {
        display: grid;
        width: 22px;
        height: 22px;
        flex: 0 0 22px;
        place-items: center;
        border-radius: 7px;
        background: rgba(255,255,255,.07);
        color: #8be0bd;
        font-size: 13px;
    }
    .sidebar .nav a:hover, .sidebar .nav a.active { background: #0a684f; color: #fff; }
    .sidebar .nav a:hover .nav-icon, .sidebar .nav a.active .nav-icon { background: rgba(255,255,255,.12); color: #fff; }
    .sidebar .nav .system-title { margin-top: 25px; }
    .sidebar .sidebar-bottom { width: 100%; margin-top: auto; padding-bottom: 62px; }
    .sidebar .sidebar-user {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 12px;
        background: rgba(255,255,255,.04);
    }
    .sidebar .avatar { display: grid; width: 35px; height: 35px; flex: 0 0 35px; place-items: center; border-radius: 50%; background: #07835e; color: #fff; font-size: 12px; font-weight: 700; }
    .sidebar .sidebar-user strong, .sidebar .sidebar-user small { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar .sidebar-user strong { color: #fff; font-size: 12px; }
    .sidebar .sidebar-user small { margin-top: 3px; color: #8ab8a9; font-size: 10px; }
    .sidebar .sidebar-caption { margin: 13px 4px 0; color: #7da89a; font-size: 10px; }
    .sidebar .logout-form { position: absolute; right: 18px; bottom: 20px; left: 18px; margin: 0; }
    .sidebar .logout-button { width: 100%; padding: 10px; border: 1px solid rgba(255,255,255,.12); border-radius: 9px; background: rgba(255,255,255,.06); color: #d1e7de; font-size: 12px; font-weight: 600; cursor: pointer; }
    .sidebar .logout-button:hover { background: rgba(255,255,255,.12); }
    @media (max-width: 900px) {
        .sidebar { width: 230px; }
        .sidebar .logout-form { right: 14px; left: 14px; }
    }
    @media (max-width: 650px) { .sidebar { display: none; } }
</style>
