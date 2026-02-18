@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;"><i class="fas fa-book" style="color:#7c3aed;"></i></div>
        <div class="stat-info"><h3>{{ $stats['total_items'] }}</h3><p>Total Library Items</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#d1fae5;"><i class="fas fa-users" style="color:#059669;"></i></div>
        <div class="stat-info"><h3>{{ $stats['total_users'] }}</h3><p>Registered Readers</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;"><i class="fas fa-book-open" style="color:#d97706;"></i></div>
        <div class="stat-info"><h3>{{ $stats['active_readers'] }}</h3><p>Active Readers</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fee2e2;"><i class="fas fa-inbox" style="color:#dc2626;"></i></div>
        <div class="stat-info"><h3>{{ $stats['pending_requests'] }}</h3><p>Pending Requests</p></div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
    <!-- Most Read Books -->
    <div class="card">
        <div class="card-title"><i class="fas fa-fire" style="color:#ef4444;"></i> Most Read Items</div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Type</th><th>Readers</th></tr></thead>
                <tbody>
                    @foreach($mostRead as $item)
                    <tr>
                        <td style="font-weight:500;">{{ Str::limit($item->title, 35) }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($item->type) }}</span></td>
                        <td><strong>{{ $item->reading_count }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Library Type Breakdown -->
    <div class="card">
        <div class="card-title"><i class="fas fa-chart-pie" style="color:#7c3aed;"></i> Collection by Type</div>
        @foreach($typeStats as $type => $count)
        <div style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                <span style="font-weight:500;text-transform:capitalize;">{{ $type }}</span>
                <span style="color:#64748b;">{{ $count }} items</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width:{{ $stats['total_items'] > 0 ? ($count/$stats['total_items']*100) : 0 }}%;"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="grid-2">
    <!-- Recent Users -->
    <div class="card">
        <div class="card-title" style="justify-content:space-between;">
            <span><i class="fas fa-user-plus" style="color:#059669;"></i> Recent Registrations</span>
            <a href="{{ route('admin.users') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
                <tbody>
                    @foreach($recentUsers as $user)
                    <tr>
                        <td style="font-weight:500;">{{ $user->name }}</td>
                        <td style="color:#64748b;font-size:13px;">{{ $user->email }}</td>
                        <td style="font-size:12px;color:#94a3b8;">{{ $user->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="card">
        <div class="card-title" style="justify-content:space-between;">
            <span><i class="fas fa-clock" style="color:#f59e0b;"></i> Pending Book Requests</span>
            <a href="{{ route('admin.requests') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        @forelse($pendingRequests as $req)
        <div style="padding:12px;border:1px solid #f1f5f9;border-radius:10px;margin-bottom:10px;">
            <div style="font-weight:600;font-size:14px;">{{ $req->title }}</div>
            <div style="font-size:12px;color:#64748b;margin:4px 0;">by {{ $req->user->name }} • {{ ucfirst($req->type) }}</div>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <form method="POST" action="{{ route('admin.requests.update', $req->id) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="approved">
                    <button class="btn btn-success btn-sm">Approve</button>
                </form>
                <form method="POST" action="{{ route('admin.requests.update', $req->id) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="status" value="rejected">
                    <button class="btn btn-danger btn-sm">Reject</button>
                </form>
            </div>
        </div>
        @empty
        <p style="color:#94a3b8;text-align:center;padding:20px;">No pending requests.</p>
        @endforelse
    </div>
</div>
@endsection
