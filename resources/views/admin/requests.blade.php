@extends('layouts.app')
@section('title', 'Book Requests')
@section('page-title', 'Book Requests')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}" class="active"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<div class="card">
    <div class="card-title"><i class="fas fa-inbox" style="color:#f59e0b;"></i> All Book Requests</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Title</th><th>Requested By</th><th>Type</th><th>Reason</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td style="font-weight:500;">{{ $req->title }}</td>
                    <td>{{ $req->user->name }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($req->type) }}</span></td>
                    <td style="max-width:200px;font-size:13px;color:#64748b;">{{ Str::limit($req->reason, 60) }}</td>
                    <td>
                        <span class="badge {{ $req->status === 'fulfilled' ? 'badge-success' : ($req->status === 'rejected' ? 'badge-danger' : ($req->status === 'approved' ? 'badge-info' : 'badge-warning')) }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:#64748b;">{{ $req->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($req->status === 'pending')
                        <div style="display:flex;gap:6px;">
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
                        @else
                        <span style="color:#94a3b8;font-size:13px;">Processed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:#94a3b8;padding:40px;">No requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $requests->links() }}</div>
</div>
@endsection
