@extends('layouts.app')
@section('title', 'Manage Library Items')
@section('page-title', 'Manage Library Items')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}" class="active"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:10px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search items..." style="width:250px;">
        <select name="type" style="width:140px;padding-left:12px;">
            <option value="">All Types</option>
            @foreach(['book','article','paper','magazine','journal','ebook'] as $t)
                <option value="{{ $t }}" {{ request('type')==$t?'selected':'' }}>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('admin.items.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Item</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th><th>Author</th><th>Type</th><th>Genre</th>
                    <th>Copies</th><th>Available</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td style="font-weight:500;max-width:200px;">{{ Str::limit($item->title, 40) }}</td>
                    <td style="color:#64748b;">{{ $item->author }}</td>
                    <td><span class="badge badge-info">{{ ucfirst($item->type) }}</span></td>
                    <td>{{ $item->genre ?? '-' }}</td>
                    <td>{{ $item->total_copies }}</td>
                    <td>
                        <span class="{{ $item->available_copies > 0 ? 'badge-success' : 'badge-danger' }} badge">
                            {{ $item->available_copies }}
                        </span>
                    </td>
                    <td>
                        <span class="{{ $item->status === 'active' ? 'badge-success' : 'badge-secondary' }} badge">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.items.destroy', $item->id) }}" onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:40px;">No items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $items->links() }}</div>
</div>
@endsection
