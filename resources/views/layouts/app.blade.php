<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'India City Manager') — CityAdmin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:opsz,wght@9..144,300;9..144,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --saffron:   #FF6B00;
            --saffron-lt:#FF8C3A;
            --green:     #138808;
            --green-lt:  #1aaa0a;
            --navy:      #0D1B2A;
            --navy-mid:  #162232;
            --navy-soft: #1E2E40;
            --slate:     #2C3E50;
            --text:      #E8EDF2;
            --text-muted:#8A9BB0;
            --border:    rgba(255,255,255,0.07);
            --card-bg:   rgba(255,255,255,0.04);
            --radius:    12px;
            --sidebar-w: 240px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--navy);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy-mid);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .brand-name {
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--saffron), #FFD580);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }
        .brand-sub {
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
        }
        .nav-section-label {
            font-size: 10px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 8px;
            margin: 12px 0 6px;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all .18s;
        }
        .nav-link:hover { background: var(--card-bg); color: var(--text); }
        .nav-link.active {
            background: rgba(255,107,0,0.15);
            color: var(--saffron-lt);
        }
        .nav-icon { font-size: 17px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }
        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--saffron), var(--green));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; }
        .user-role { font-size: 11px; color: var(--text-muted); }

        .logout-btn {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 8px 10px;
            background: none; border: 1px solid var(--border);
            border-radius: 8px; color: var(--text-muted);
            font-size: 13px; font-family: inherit;
            cursor: pointer; transition: all .18s;
        }
        .logout-btn:hover { border-color: #e74c3c55; color: #e74c3c; background: rgba(231,76,60,0.07); }

        /* ── MAIN ── */
        .main-content {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            padding: 18px 32px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--navy-mid);
            position: sticky; top: 0; z-index: 50;
        }
        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 22px;
            font-weight: 600;
        }
        .page-breadcrumb {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }
        .topbar-actions { display: flex; gap: 10px; align-items: center; }

        .page-body { padding: 32px; flex: 1; }

        /* ── ALERTS ── */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 14px;
            display: flex; align-items: center; gap: 8px;
        }
        .alert-success { background: rgba(19,136,8,0.15); border: 1px solid rgba(19,136,8,0.3); color: #4ade80; }
        .alert-error   { background: rgba(231,76,60,0.15); border: 1px solid rgba(231,76,60,0.3); color: #f87171; }

        /* ── CARDS ── */
        .card {
            background: var(--navy-soft);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-weight: 600; font-size: 15px; }
        .card-body { padding: 20px; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all .18s;
            white-space: nowrap;
        }
        .btn-primary {
            background: var(--saffron);
            color: #fff;
        }
        .btn-primary:hover { background: var(--saffron-lt); transform: translateY(-1px); }
        .btn-secondary {
            background: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text-muted);
        }
        .btn-secondary:hover { color: var(--text); border-color: rgba(255,255,255,0.2); }
        .btn-danger { background: rgba(231,76,60,0.15); border: 1px solid rgba(231,76,60,0.3); color: #f87171; }
        .btn-danger:hover { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }
        .btn-success { background: rgba(19,136,8,0.2); border: 1px solid rgba(19,136,8,0.4); color: #4ade80; }
        .btn-success:hover { background: var(--green); color: #fff; }

        /* ── FORM ELEMENTS ── */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; letter-spacing: 0.04em; text-transform: uppercase; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            background: var(--navy-mid);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            transition: border-color .18s;
            outline: none;
        }
        .form-control:focus { border-color: var(--saffron); box-shadow: 0 0 0 3px rgba(255,107,0,0.12); }
        .form-control::placeholder { color: var(--text-muted); }
        .form-error { color: #f87171; font-size: 12px; margin-top: 5px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 1px solid var(--border); }
        th {
            text-align: left;
            padding: 10px 16px;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 600;
        }
        td { padding: 13px 16px; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.04); }
        tbody tr:hover { background: var(--card-bg); }
        tbody tr:last-child td { border-bottom: none; }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-active   { background: rgba(19,136,8,0.15); color: #4ade80; }
        .badge-inactive { background: rgba(231,76,60,0.1); color: #f87171; }

        /* ── PAGINATION ── */
        .pagination { display: flex; gap: 6px; justify-content: center; padding: 16px 0 0; }
        .pagination .page-item .page-link {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            transition: all .18s;
        }
        .pagination .page-item.active .page-link { background: var(--saffron); border-color: var(--saffron); color: #fff; }
        .pagination .page-item .page-link:hover { color: var(--text); border-color: rgba(255,255,255,0.2); }
        .pagination .page-item.disabled .page-link { opacity: 0.4; pointer-events: none; }

        /* ── CHECKBOX TOGGLE ── */
        .toggle-wrap { display: flex; align-items: center; gap: 10px; }
        .toggle { position: relative; width: 42px; height: 24px; }
        .toggle input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; inset: 0;
            background: rgba(255,255,255,0.1);
            border-radius: 24px;
            cursor: pointer;
            transition: .2s;
        }
        .toggle-slider::before {
            content: ''; position: absolute;
            width: 18px; height: 18px;
            left: 3px; bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .2s;
        }
        .toggle input:checked + .toggle-slider { background: var(--green); }
        .toggle input:checked + .toggle-slider::before { transform: translateX(18px); }

        /* ── STATS ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--navy-soft);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
        }
        .stat-saffron::before { background: var(--saffron); }
        .stat-green::before  { background: var(--green); }
        .stat-blue::before   { background: #3b82f6; }

        .stat-label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 10px; }
        .stat-value { font-family: 'Fraunces', serif; font-size: 36px; font-weight: 600; line-height: 1; }
        .stat-icon  { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 36px; opacity: 0.12; }

        /* ── SEARCH ── */
        .search-wrap { position: relative; }
        .search-wrap .form-control { padding-left: 38px; }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 16px; pointer-events: none; }

        .empty-state { text-align: center; padding: 48px; color: var(--text-muted); }
        .empty-state .empty-icon { font-size: 48px; margin-bottom: 12px; opacity: .4; }
        .empty-state p { font-size: 15px; }

        select.form-control option { background: var(--navy-mid); }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-name">🇮🇳 CityAdmin</div>
            <div class="brand-sub">India City Manager</div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Main</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⊞</span> Dashboard
            </a>

            <div class="nav-section-label">Management</div>
            <a href="{{ route('cities.index') }}" class="nav-link {{ request()->routeIs('cities.*') ? 'active' : '' }}">
                <span class="nav-icon">🏙</span> Cities
            </a>
            <a href="{{ route('cities.create') }}" class="nav-link {{ request()->routeIs('cities.create') ? 'active' : '' }}">
                <span class="nav-icon">＋</span> Add City
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>⏻</span> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-breadcrumb">@yield('breadcrumb', 'CityAdmin / Dashboard')</div>
            </div>
            <div class="topbar-actions">@yield('topbar-actions')</div>
        </div>

        <div class="page-body">
            @if(session('success'))
                <div class="alert alert-success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">✕ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

</body>
</html>
