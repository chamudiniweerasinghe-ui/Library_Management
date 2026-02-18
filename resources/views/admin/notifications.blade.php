@extends('layouts.app')
@section('title', 'Send Notifications')
@section('page-title', 'Send Email Notifications')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}" class="active"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-title"><i class="fas fa-paper-plane" style="color:#4f46e5;"></i> Compose Email</div>
        <form method="POST" action="{{ route('admin.notifications.send') }}">
            @csrf
            <div class="form-group">
                <label>Recipients</label>
                <select name="recipients" id="recipient-type" onchange="toggleRecipients(this.value)">
                    <option value="all">All Users ({{ $users->count() }} users)</option>
                    <option value="specific">Specific Users</option>
                </select>
            </div>
            <div id="specific-users" style="display:none;" class="form-group">
                <label>Select Users</label>
                <div style="border:1px solid #e2e8f0;border-radius:10px;max-height:200px;overflow-y:auto;padding:10px;">
                    @foreach($users as $user)
                    <label style="display:flex;align-items:center;gap:10px;padding:6px;cursor:pointer;border-radius:6px;" class="user-check-label">
                        <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" style="width:auto;padding:0;">
                        <span>{{ $user->name }} <small style="color:#94a3b8;">{{ $user->email }}</small></span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div class="form-group">
                <label>Subject *</label>
                <input type="text" name="subject" placeholder="Email subject..." required>
            </div>
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" rows="8" placeholder="Type your message here..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Notification</button>
        </form>
    </div>

    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-title"><i class="fas fa-users" style="color:#059669;"></i> User Email List ({{ $users->count() }})</div>
            <div style="max-height:300px;overflow-y:auto;">
                @foreach($users as $user)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;border-bottom:1px solid #f1f5f9;">
                    <div>
                        <div style="font-weight:500;font-size:14px;">{{ $user->name }}</div>
                        <div style="font-size:12px;color:#64748b;">{{ $user->email }}</div>
                    </div>
                    <span style="font-size:11px;color:#94a3b8;">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-history" style="color:#7c3aed;"></i> Recent Broadcasts</div>
            @forelse($broadcasts as $b)
            <div style="padding:12px;border:1px solid #f1f5f9;border-radius:10px;margin-bottom:10px;">
                <div style="font-weight:600;font-size:14px;">{{ $b->subject }}</div>
                <div style="font-size:12px;color:#64748b;margin:4px 0;">
                    To: {{ $b->recipients === 'all' ? 'All Users' : 'Specific Users' }}
                </div>
                <div style="font-size:11px;color:#94a3b8;">{{ $b->created_at->diffForHumans() }}</div>
            </div>
            @empty
            <p style="color:#94a3b8;text-align:center;padding:20px;">No broadcasts sent yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleRecipients(val) {
    document.getElementById('specific-users').style.display = val === 'specific' ? 'block' : 'none';
}
</script>
@endpush
