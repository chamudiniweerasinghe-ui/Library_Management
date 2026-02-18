{{-- resources/views/admin/users.blade.php --}}
@extends('layouts.app')
@section('title', 'All Users')
@section('page-title', 'Registered Users')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}" class="active"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<div class="card">
    <div class="card-title" style="justify-content:space-between;">
        <span><i class="fas fa-users" style="color:#4f46e5;"></i> All Registered Users ({{ $users->total() }})</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Name</th><th>Username</th><th>Email</th><th>Books Read</th><th>Joined</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td style="font-weight:500;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#4f46e5,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;font-size:14px;">
                                {{ strtoupper(substr($user->name,0,1)) }}
                            </div>
                            {{ $user->name }}
                        </div>
                    </td>
                    <td style="color:#64748b;">@{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td><strong>{{ $user->reading_progress_count ?? 0 }}</strong></td>
                    <td style="font-size:13px;color:#64748b;">{{ $user->created_at->format('M d, Y') }}</td>
                    <td><span class="badge badge-success">Active</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $users->links() }}</div>
</div>
@endsection
