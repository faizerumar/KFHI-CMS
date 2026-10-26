<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Child Officer Dashboard - KFHI CMS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f5;
            color: #1f2937;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 25px 18px;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #2e7d32;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .nav-title {
            font-size: 11px;
            font-weight: 700;
            color: #9ca3af;
            margin: 25px 10px 10px;
            letter-spacing: 1px;
        }

        .nav-link {
            display: block;
            text-decoration: none;
            color: #4b5563;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #e8f5e9;
            color: #2e7d32;
        }

        /* Main */
        .main-content {
            flex: 1;
            padding: 25px 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .header h1 {
            font-size: 22px;
        }

        .officer-name {
            color: #2e7d32;
            font-weight: 600;
        }

        .welcome {
            margin-top: 35px;
        }

        .welcome h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #6b7280;
        }

        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            display: block;
            background: #ffffff;
            padding: 22px;
            border-radius: 15px;
            border: 1px solid #e5e7eb;
            color: inherit;
            text-decoration: none;
        }

        .stat-card:hover,
        .stat-card:focus-visible {
            border-color: #81c784;
        }

        .stat-title {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
            color: #2e7d32;
        }

        /* Quick Actions */
        .section {
            margin-top: 35px;
        }

        .section h3 {
            margin-bottom: 15px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .action-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 15px;
            padding: 25px;
            text-decoration: none;
            color: #1f2937;
        }

        .action-card:hover {
            border-color: #81c784;
        }

        .action-card strong {
            display: block;
            margin-bottom: 8px;
            color: #2e7d32;
        }

        .action-card span {
            font-size: 13px;
            color: #6b7280;
        }

        /* Recent Children */
        .table-container {
            background: #ffffff;
            border-radius: 15px;
            border: 1px solid #e5e7eb;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        th {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }

        .view-btn {
            color: #2e7d32;
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .dashboard-container {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/child-officer-sidebar.css') }}">
    <style>
        body { background:#f7f9fc; color:#142336; font-family:Arial,Helvetica,sans-serif; }
        .dashboard-container { display:flex; min-height:100vh; }
        .main-content { min-width:0; flex:1 1 auto; padding:0 34px 42px; }
        .header { min-height:66px; margin:0 0 22px; padding:0; border-bottom:1px solid #e3e9ee; }
        .header h1 { color:#142336; font-size:17px; }
        .header > div { padding:8px 12px; border:1px solid #e3e9ee; border-radius:10px; background:#fff; color:#718096; font-size:11px; text-align:right; }
        .officer-name { display:block; margin-top:3px; color:#142336; font-size:13px; }
        .welcome { position:relative; overflow:hidden; margin-top:0; padding:26px 32px; border-radius:23px; background:linear-gradient(110deg,#07533f 0%,#08725a 68%,#168875 100%); color:#fff; box-shadow:0 12px 24px #07533f20; }
        .welcome::after { position:absolute; top:-80px; right:40px; width:260px; height:260px; border:30px solid #ffffff10; border-radius:50%; content:""; }
        .welcome h2 { position:relative; z-index:1; margin:0 0 8px; color:#fff; font-size:clamp(22px,3vw,28px); letter-spacing:-.03em; }
        .welcome p { position:relative; z-index:1; color:#d2ece3; font-size:12px; }
        .stats { grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; margin-top:20px; }
        .stat-card { min-width:0; min-height:125px; padding:17px 18px; border:1px solid #e3e9ee; border-radius:15px; background:#fff; box-shadow:0 2px 5px #14233606; transition:border-color .15s,transform .15s; }
        .stat-card:hover,.stat-card:focus-visible { transform:translateY(-1px); border-color:#b8dfcf; outline:none; }
        .stat-title { color:#718096; font-size:12px; }
        .stat-value { margin-top:12px; color:#087957; font-size:26px; letter-spacing:-.03em; }
        .section { margin-top:20px; padding:21px; border:1px solid #e3e9ee; border-radius:16px; background:#fff; box-shadow:0 2px 5px #14233605; }
        .section h3 { margin-bottom:14px; color:#142336; font-size:14px; }
        .quick-actions { grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; }
        .action-card { min-width:0; min-height:84px; padding:15px; border:1px solid #e4e9ee; border-radius:11px; background:#fff; color:#243448; transition:border-color .15s,transform .15s; }
        .action-card:hover { transform:translateY(-1px); border-color:#b8dfcf; }
        .action-card strong { color:#087957; font-size:12px; }
        .action-card span { color:#718096; font-size:11px; line-height:1.5; }
        .table-container { overflow-x:auto; border:1px solid #e3e9ee; border-radius:12px; }
        .table-container table { min-width:600px; }
        .table-container th { background:#f7f9fc; color:#718096; font-size:10px; letter-spacing:.05em; }
        .table-container td { color:#344256; font-size:12px; }
        .view-btn { color:#087957; }
        @media(max-width:1100px) { .main-content { padding-right:22px; padding-left:22px; }.stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:760px) { .main-content { padding:0 16px 28px; }.header { min-height:58px; margin-bottom:14px; }.welcome { padding:21px; }.quick-actions { grid-template-columns:1fr; }.section { padding:16px; } }
        @media(max-width:420px) { .stats { grid-template-columns:1fr; }.header { align-items:flex-start; flex-direction:column; padding:12px 0; }.header > div { text-align:left; } }
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>

<div class="dashboard-container">

    <!-- Sidebar -->
    <aside class="officer-sidebar">@include('child_officer.partials.sidebar-nav')</aside>


    <!-- Main Content -->
    <main class="main-content">

        <!-- Header -->
        <header class="header">

            <h1>Child Officer Dashboard</h1>

            <div>
                Child Officer
                <span class="officer-name">
                    {{ auth()->user()->name }}
                </span>
            </div>

        </header>


        <!-- Welcome -->
        <section class="welcome">

            <h2>
                {{ $greeting }}, {{ auth()->user()->name }}
            </h2>

            <p>
                Manage and monitor registered children.
            </p>

        </section>


        <!-- Statistics -->
        <section class="stats">

            <a href="{{ route('child_officer.children.index') }}" class="stat-card">
                <div class="stat-title">
                    Total Children
                </div>

                <div class="stat-value">
                    {{ $totalChildren }}
                </div>
            </a>


            <a href="{{ route('child_officer.children.index', ['status' => 'active']) }}" class="stat-card">
                <div class="stat-title">
                    Active Children
                </div>

                <div class="stat-value">
                    {{ $activeChildren }}
                </div>
            </a>


            <a href="{{ route('child_officer.children.index', ['status' => 'inactive']) }}" class="stat-card">
                <div class="stat-title">
                    Inactive Children
                </div>

                <div class="stat-value">
                    {{ $inactiveChildren }}
                </div>
            </a>


            <a href="{{ route('child_officer.follow-ups.index') }}" class="stat-card">
                <div class="stat-title">
                    Follow-ups
                </div>

                <div class="stat-value">
                    {{ $followUps }}
                </div>
            </a>

            <a href="{{ route('child_officer.follow-ups.index', ['status' => 'overdue']) }}" class="stat-card">
                <div class="stat-title">Overdue Follow-ups</div>
                <div class="stat-value">{{ $overdueFollowUps }}</div>
            </a>

            <a href="{{ route('child_officer.follow-ups.index', ['due' => 'upcoming']) }}" class="stat-card">
                <div class="stat-title">Upcoming Follow-ups</div>
                <div class="stat-value">{{ $upcomingFollowUps }}</div>
            </a>

        </section>


        <!-- Quick Actions -->
        <section class="section">

            <h3>
                Quick Actions
            </h3>

            <div class="quick-actions">

            <a href="{{ route('child_officer.children.create') }}"
            class="action-card">

                    <strong>
                        Register Child
                    </strong>

                    <span>
                        Register a new child in the system.
                    </span>

                </a>


                <a href="{{ route('child_officer.qr.scan') }}" class="action-card">

                    <strong>
                        Scan QR
                    </strong>

                    <span>
                        Scan a child's secure QR code.
                    </span>

                </a>


                <a href="{{ route('child_officer.children.index') }}"
                class="action-card">

                    <strong>
                        Search Child
                    </strong>

                    <span>
                        Search and manage registered children.
                    </span>

                </a>

            </div>

        </section>


        <!-- Recent Children -->
        <section class="section">

            <h3>
                Recent Children
            </h3>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>District</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentChildren as $child)

                            <tr>

                                <td>
                                    {{ $child->child_code }}
                                </td>

                                <td>
                                    {{ $child->first_name }}
                                    {{ $child->middle_name }}
                                    {{ $child->last_name }}
                                </td>

                                <td>
                                    {{ $child->district ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ ucfirst($child->status) }}
                                </td>

                                <td>
                                <a href="{{ route('child_officer.children.show', $child) }}"
   class="view-btn">
    View
</a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    No children registered yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
