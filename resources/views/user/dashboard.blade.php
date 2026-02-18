@extends('layouts.app')
@section('title', 'My Dashboard - LibraryMS')
@section('page-title', 'My Dashboard')

@section('sidebar-nav')
<div class="nav-section">Main</div>
<div class="nav-item"><a href="{{ route('user.dashboard') }}" class="active"><i class="fas fa-home"></i> Dashboard</a></div>
<div class="nav-item"><a href="{{ route('user.browse') }}"><i class="fas fa-search"></i> Browse Library</a></div>
<div class="nav-section">My Library</div>
<div class="nav-item"><a href="{{ route('user.reading') }}"><i class="fas fa-book-open"></i> Currently Reading</a></div>
<div class="nav-item"><a href="{{ route('user.completed') }}"><i class="fas fa-check-circle"></i> Completed</a></div>
<div class="nav-item"><a href="{{ route('user.wishlist') }}"><i class="fas fa-heart"></i> Wishlist</a></div>
<div class="nav-section">Requests</div>
<div class="nav-item"><a href="{{ route('user.requests') }}"><i class="fas fa-paper-plane"></i> My Requests</a></div>
<div class="nav-item"><a href="{{ route('user.request.create') }}"><i class="fas fa-plus-circle"></i> Request a Book</a></div>
@endsection

@section('content')
<div style="margin-bottom:24px;">
    <h2 style="font-size:22px;color:#1e293b;">Welcome back, {{ auth()->user()->name }}! 👋</h2>
    <p style="color:#64748b;font-size:14px;">Here's your reading activity overview.</p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;"><i class="fas fa-book-open" style="color:#7c3aed;"></i></div>
        <div class="stat-info"><h3>{{ $stats['reading'] }}</h3><p>Currently Reading</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#d1fae5;"><i class="fas fa-check-circle" style="color:#059669;"></i></div>
        <div class="stat-info"><h3>{{ $stats['completed'] }}</h3><p>Books Completed</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;"><i class="fas fa-heart" style="color:#2563eb;"></i></div>
        <div class="stat-info"><h3>{{ $stats['wishlist'] }}</h3><p>In Wishlist</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;"><i class="fas fa-paper-plane" style="color:#d97706;"></i></div>
        <div class="stat-info"><h3>{{ $stats['requests'] }}</h3><p>Book Requests</p></div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
    <!-- Currently Reading -->
    <div class="card">
        <div class="card-title"><i class="fas fa-book-open" style="color:#7c3aed;"></i> Currently Reading</div>
        @forelse($currentlyReading as $item)
        <div style="display:flex;gap:14px;align-items:center;margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid #f1f5f9;">
            <div style="width:48px;height:60px;background:linear-gradient(135deg,#4f46e5,#06b6d4);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;flex-shrink:0;">📖</div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:600;font-size:14px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->libraryItem->title }}</div>
                <div style="font-size:12px;color:#64748b;margin-bottom:8px;">{{ $item->libraryItem->author }}</div>
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $item->progress_percent }}%;"></div></div>
                <div style="font-size:11px;color:#94a3b8;margin-top:4px;">{{ $item->progress_percent }}% complete</div>
            </div>
            <a href="{{ route('user.update-progress', $item->id) }}" class="btn btn-primary btn-sm">Update</a>
        </div>
        @empty
        <div style="text-align:center;padding:30px;color:#94a3b8;">
            <i class="fas fa-book" style="font-size:40px;margin-bottom:12px;display:block;"></i>
            Not reading anything yet. <a href="{{ route('user.browse') }}">Browse library</a>
        </div>
        @endforelse
    </div>

    <!-- Suggestions -->
    <div class="card">
        <div class="card-title"><i class="fas fa-lightbulb" style="color:#f59e0b;"></i> Recommended for You</div>
        @forelse($suggestions as $item)
        <div style="display:flex;gap:14px;align-items:center;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #f1f5f9;">
            <div style="width:44px;height:56px;background:linear-gradient(135deg,#059669,#06b6d4);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;flex-shrink:0;">
                {{ $item->type === 'book' ? '📚' : ($item->type === 'paper' ? '📄' : '📰') }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-weight:600;font-size:14px;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->title }}</div>
                <div style="font-size:12px;color:#64748b;">{{ $item->author }}</div>
                <span class="badge badge-info" style="font-size:10px;margin-top:4px;">{{ ucfirst($item->genre ?? $item->type) }}</span>
            </div>
            <form method="POST" action="{{ route('user.add-to-reading', $item->id) }}">
                @csrf
                <button class="btn btn-success btn-sm">Add</button>
            </form>
        </div>
        @empty
        <p style="color:#94a3b8;text-align:center;padding:20px;">No suggestions yet. Update your preferences!</p>
        @endforelse
    </div>
</div>

<!-- All Library Items -->
<div class="card">
    <div class="card-title" style="justify-content:space-between;">
        <span><i class="fas fa-layer-group" style="color:#4f46e5;"></i> Library Collection</span>
        <a href="{{ route('user.browse') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;">
        @foreach($libraryItems as $item)
        <div class="book-card">
            <div class="book-cover" style="background:{{ ['linear-gradient(135deg,#4f46e5,#7c3aed)','linear-gradient(135deg,#059669,#06b6d4)','linear-gradient(135deg,#dc2626,#f59e0b)','linear-gradient(135deg,#7c3aed,#ec4899)'][($loop->index % 4)] }};">
                {{ $item->type === 'book' ? '📚' : ($item->type === 'paper' ? '📄' : ($item->type === 'journal' ? '📰' : '📝')) }}
            </div>
            <div class="book-info">
                <div class="book-title">{{ Str::limit($item->title, 40) }}</div>
                <div class="book-author">{{ $item->author }}</div>
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <span class="badge badge-secondary">{{ ucfirst($item->type) }}</span>
                    <span style="font-size:12px;color:{{ $item->available_copies > 0 ? '#059669' : '#dc2626' }};">
                        {{ $item->available_copies > 0 ? 'Available' : 'Unavailable' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('user.add-to-reading', $item->id) }}" style="margin-top:10px;">
                    @csrf
                    <button class="btn btn-primary btn-sm" style="width:100%;">
                        <i class="fas fa-plus"></i> Start Reading
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
