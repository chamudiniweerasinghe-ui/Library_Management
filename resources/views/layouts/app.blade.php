<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LibraryMS')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --secondary: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-width: 260px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f1f5f9; color:#334155; }
        .sidebar {
            position:fixed; left:0; top:0; height:100vh; width:var(--sidebar-width);
            background:linear-gradient(180deg,#1e1b4b 0%,#312e81 100%);
            padding:0; overflow-y:auto; z-index:1000; transition:0.3s;
        }
        .sidebar-brand {
            padding:24px 20px; border-bottom:1px solid rgba(255,255,255,0.1);
            display:flex; align-items:center; gap:12px;
        }
        .sidebar-brand i { font-size:28px; color:#818cf8; }
        .sidebar-brand span { font-size:20px; font-weight:700; color:#fff; }
        .sidebar-brand small { display:block; font-size:11px; color:#a5b4fc; }
        .nav-section { padding:20px 16px 8px; font-size:11px; font-weight:600; color:#6366f1; text-transform:uppercase; letter-spacing:1px; }
        .nav-item a {
            display:flex; align-items:center; gap:12px; padding:11px 20px;
            color:#c7d2fe; text-decoration:none; border-radius:8px; margin:2px 8px;
            transition:0.2s; font-size:14px;
        }
        .nav-item a:hover, .nav-item a.active {
            background:rgba(99,102,241,0.3); color:#fff;
        }
        .nav-item a i { width:18px; text-align:center; font-size:15px; }
        .main-content { margin-left:var(--sidebar-width); min-height:100vh; }
        .topbar {
            background:#fff; padding:16px 28px; display:flex; justify-content:space-between;
            align-items:center; box-shadow:0 1px 3px rgba(0,0,0,0.08); position:sticky; top:0; z-index:100;
        }
        .topbar-title { font-size:20px; font-weight:600; color:#1e293b; }
        .topbar-right { display:flex; align-items:center; gap:16px; }
        .notif-btn { position:relative; background:none; border:none; cursor:pointer; font-size:18px; color:#64748b; }
        .notif-badge {
            position:absolute; top:-4px; right:-4px; background:var(--danger);
            color:#fff; border-radius:50%; width:16px; height:16px; font-size:9px;
            display:flex; align-items:center; justify-content:center;
        }
        .user-avatar {
            width:38px; height:38px; border-radius:50%; background:var(--primary);
            display:flex; align-items:center; justify-content:center; color:#fff; font-weight:600; cursor:pointer;
        }
        .dropdown { position:relative; }
        .dropdown-menu {
            display:none; position:absolute; right:0; top:48px; background:#fff;
            box-shadow:0 10px 30px rgba(0,0,0,0.12); border-radius:12px; min-width:180px;
            padding:8px; z-index:200;
        }
        .dropdown:hover .dropdown-menu { display:block; }
        .dropdown-menu a { display:flex; align-items:center; gap:10px; padding:10px 14px; color:#475569; text-decoration:none; border-radius:8px; font-size:14px; }
        .dropdown-menu a:hover { background:#f1f5f9; }
        .page-content { padding:28px; }
        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px; margin-bottom:28px; }
        .stat-card {
            background:#fff; border-radius:16px; padding:24px; display:flex;
            align-items:center; gap:18px; box-shadow:0 1px 3px rgba(0,0,0,0.06);
        }
        .stat-icon { width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:24px; }
        .stat-info h3 { font-size:28px; font-weight:700; color:#1e293b; }
        .stat-info p { font-size:13px; color:#64748b; margin-top:2px; }
        .card { background:#fff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.06); }
        .card-title { font-size:16px; font-weight:600; color:#1e293b; margin-bottom:18px; display:flex; align-items:center; gap:8px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { background:#f8fafc; padding:12px 16px; text-align:left; font-weight:600; color:#475569; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; }
        td { padding:14px 16px; border-bottom:1px solid #f1f5f9; color:#334155; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#fafbff; }
        .badge { padding:4px 10px; border-radius:20px; font-size:12px; font-weight:500; }
        .badge-success { background:#d1fae5; color:#065f46; }
        .badge-warning { background:#fef3c7; color:#92400e; }
        .badge-danger { background:#fee2e2; color:#991b1b; }
        .badge-info { background:#dbeafe; color:#1e40af; }
        .badge-secondary { background:#f1f5f9; color:#475569; }
        .btn { padding:9px 18px; border-radius:8px; border:none; cursor:pointer; font-size:14px; font-weight:500; text-decoration:none; display:inline-flex; align-items:center; gap:8px; transition:0.2s; }
        .btn-primary { background:var(--primary); color:#fff; }
        .btn-primary:hover { background:var(--primary-dark); }
        .btn-success { background:var(--success); color:#fff; }
        .btn-danger { background:var(--danger); color:#fff; }
        .btn-warning { background:var(--warning); color:#fff; }
        .btn-outline { background:transparent; border:1px solid #e2e8f0; color:#475569; }
        .btn-sm { padding:6px 12px; font-size:12px; }
        .form-group { margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:500; color:#374151; margin-bottom:6px; }
        input, select, textarea {
            width:100%; padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px;
            font-size:14px; color:#334155; background:#fff; outline:none; transition:0.2s;
            font-family:inherit;
        }
        input:focus, select:focus, textarea:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .alert { padding:14px 18px; border-radius:10px; margin-bottom:20px; font-size:14px; }
        .alert-success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
        .alert-danger { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
        .progress-bar { background:#e2e8f0; border-radius:8px; height:8px; overflow:hidden; }
        .progress-fill { height:100%; border-radius:8px; background:linear-gradient(90deg,var(--primary),var(--secondary)); transition:0.3s; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .book-card {
            background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.06);
            transition:0.2s; cursor:pointer;
        }
        .book-card:hover { transform:translateY(-3px); box-shadow:0 8px 25px rgba(0,0,0,0.1); }
        .book-cover {
            height:180px; background:linear-gradient(135deg,#4f46e5,#06b6d4);
            display:flex; align-items:center; justify-content:center; font-size:48px; color:#fff;
        }
        .book-info { padding:16px; }
        .book-title { font-size:15px; font-weight:600; color:#1e293b; margin-bottom:4px; }
        .book-author { font-size:13px; color:#64748b; margin-bottom:10px; }
        @media(max-width:768px) {
            .sidebar { transform:translateX(-100%); }
            .main-content { margin-left:0; }
            .grid-2,.grid-3 { grid-template-columns:1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open"></i>
        <div>
            <span>LibraryMS</span>
            <small>Management System</small>
        </div>
    </div>
    @yield('sidebar-nav')
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <button class="notif-btn">
                <i class="fas fa-bell"></i>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                @endif
            </button>
            <div class="dropdown">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                <div class="dropdown-menu">
                    <a href="#"><i class="fas fa-user"></i> {{ auth()->user()->name }}</a>
                    <a href="#"><i class="fas fa-cog"></i> Settings</a>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="page-content">
        @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
        @yield('content')
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
@stack('scripts')
</body>
</html>
