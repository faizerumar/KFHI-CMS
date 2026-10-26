<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | KFHI-CMS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f7f9fc;
            color: #142336;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Unified Admin Sidebar */
        .sidebar {
            width: 260px;
            background: #063c30;
            padding: 18px;
            box-shadow: 8px 0 24px rgba(6, 60, 48, 0.12);
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            color: #d8eee6;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-align: left;
            padding: 0 6px 17px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            text-decoration: none;
        }

        .brand img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            margin: 0;
        }

        .brand h2 {
            color: #ffffff;
            font-size: 14px;
            letter-spacing: 0.7px;
        }

        .brand p {
            color: #6cdbb0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            margin-top: 3px;
        }

        .nav {
            margin-top: 27px;
        }

        .nav-title {
            font-size: 11px;
            color: #55cba1;
            text-transform: uppercase;
            margin: 0 10px 10px;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .nav a {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #b9d8ce;
            padding: 11px 12px;
            margin: 3px 0;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .nav a:hover, .nav a.active {
            background: #0a684f;
            color: #ffffff;
        }

        .nav a .nav-icon {
            display: grid;
            width: 22px;
            height: 22px;
            flex: 0 0 22px;
            place-items: center;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.07);
            color: #8be0bd;
            font-size: 13px;
        }

        .nav a:hover .nav-icon, .nav a.active .nav-icon {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .nav .system-title { margin-top: 25px; }

        .sidebar-bottom { width: 100%; margin-top: auto; padding-bottom: 62px; }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
        }

        .avatar {
            display: grid;
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            place-items: center;
            border-radius: 50%;
            background: #07835e;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
        }

        .sidebar-user strong, .sidebar-user small { display: block; }
        .sidebar-user strong { color: #ffffff; font-size: 12px; }
        .sidebar-user small { margin-top: 3px; color: #8ab8a9; font-size: 10px; }
        .sidebar-caption { margin: 13px 4px 0; color: #7da89a; font-size: 10px; }

        .logout-form {
            position: absolute;
            left: 18px;
            right: 18px;
            bottom: 20px;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #d1e7de;
            padding: 10px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        /* Main Content Container */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 30px 34px;
            min-height: 100vh;
        }

        /* Standard Top Bar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .topbar h1 {
            color: #142336;
            font-size: 26px;
        }

        .topbar p {
            color: #718096;
            font-size: 13px;
            margin-top: 4px;
        }

        .user-info {
            text-align: right;
            background: #ffffff;
            padding: 8px 16px;
            border-radius: 10px;
            border: 1px solid #e3e9ee;
        }

        .user-info strong {
            display: block;
            color: #142336;
            font-size: 14px;
        }

        .user-info span {
            color: #718096;
            font-size: 12px;
            font-weight: bold;
        }

        /* Unified Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success, .success-alert {
            background: #e9f8f1;
            color: #176b4d;
            border: 1px solid #c9eddd;
        }

        .alert-error, .error-alert, .alert-danger {
            background: #fff0ef;
            color: #a43a35;
            border: 1px solid #f5d5d3;
        }

        /* Standard Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary, .add-btn {
            background: #087957;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(8, 121, 87, 0.18);
        }

        .btn-primary:hover, .add-btn:hover {
            background: #066246;
        }

        .btn-secondary {
            background: #eaf1ed;
            color: #315a49;
        }

        .btn-secondary:hover {
            background: #dce9e2;
        }

        /* Keep admin content aligned as cards, forms and tables grow. */
        .main { min-width: 0; }
        .main > * { min-width: 0; }
        .card {
            min-width: 0;
            border: 1px solid #e3e9ee;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(20, 35, 54, 0.04);
        }
        .table-wrapper, .table-responsive, .overflow-x-auto { max-width: 100%; overflow-x: auto; }
        .table-wrapper { border: 1px solid #e3e9ee; border-radius: 12px; }
        .table-wrapper table { min-width: 720px; }
        input:not([type="checkbox"]):not([type="radio"]), select, textarea {
            max-width: 100%;
            border-color: #d7e1e8;
            border-radius: 9px;
        }
        input:focus, select:focus, textarea:focus {
            outline: 3px solid rgba(8, 121, 87, 0.12);
            border-color: #168568;
        }
        .form-grid, .filters, .create-form { min-width: 0; }
        img, video, canvas { max-width: 100%; }

        /* Responsive Breakpoints */
        @media (max-width: 900px) {
            .sidebar {
                width: 230px;
            }
            .main {
                margin-left: 230px;
                width: calc(100% - 230px);
                padding: 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                display: none;
            }
            .main {
                margin-left: 0;
                width: 100%;
                padding: 16px;
            }
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    @yield('styles')
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>

<div class="layout">
    @include('admin.partials.sidebar')

    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('page_title')</h1>
                <p>@yield('page_description')</p>
            </div>
            <div class="user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
            </div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

@yield('scripts')
</body>
</html>
