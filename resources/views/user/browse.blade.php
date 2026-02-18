@extends('layouts.app')
@section('title', 'Browse Library')
@section('page-title', 'Browse Library')

@section('sidebar-nav')
<div class="nav-section">Main</div>
<div class="nav-item"><a href="{{ route('user.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></div>
<div class="nav-item"><a href="{{ route('user.browse') }}" class="active"><i class="fas fa-search"></i> Browse Library</a></div>
<div class="nav-section">My Library</div>
<div class="nav-item"><a href="{{ route('user.reading') }}"><i class="fas fa-book-open"></i> Currently Reading</a></div>
<div class="nav-item"><a href="{{ route('user.completed') }}"><i class="fas fa-check-circle"></i> Completed</a></div>
<div class="nav-item"><a href="{{ route('user.wishlist') }}"><i class="fas fa-heart"></i> Wishlist</a></div>
<div class="nav-section">Requests</div>
<div class="nav-item"><a href="{{ route('user.requests') }}"><i class="fas fa-paper-plane"></i> My Requests</a></div>
<div class="nav-item"><a href="{{ route('user.request.create') }}"><i class="fas fa-plus-circle"></i> Request a Book</a></div>
@endsection

@section('content')
<!-- Search & Filter -->
<div class="card" style="margin-bottom:24px;">
    <form method="GET" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;">
        <div style="flex:1;min-width:200px;">
            <label>Search</label>
            <div class="input-wrap" style="position:relative;">
                <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, author..." style="padding-left:38px;">
            </div>
        </div>
        <div>
            <label>Type</label>
            <select name="type" style="width:150px;padding-left:12px;">
                <option value="">All Types</option>
                @foreach(['book','article','paper','magazine','journal','ebook'] as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Genre</label>
            <select name="genre" style="width:150px;padding-left:12px;">
                <option value="">All Genres</option>
                @foreach($genres as $g)
                    <option value="{{ $g }}" {{ request('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('user.browse') }}" class="btn btn-outline">Reset</a>
    </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;">
    @forelse($items as $item)
    <div class="book-card">
        <div class="book-cover" style="background:{{ ['linear-gradient(135deg,#4f46e5,#7c3aed)','linear-gradient(135deg,#059669,#06b6d4)','linear-gradient(135deg,#dc2626,#f59e0b)','linear-gradient(135deg,#7c3aed,#ec4899)','linear-gradient(135deg,#0891b2,#0284c7)'][($loop->index % 5)] }};">
            {{ $item->type === 'book' ? '📚' : ($item->type === 'paper' ? '📄' : ($item->type === 'journal' ? '📰' : '📝')) }}
        </div>
        <div class="book-info">
            <div class="book-title">{{ Str::limit($item->title, 45) }}</div>
            <div class="book-author"><i class="fas fa-user" style="font-size:11px;"></i> {{ $item->author }}</div>
            @if($item->published_year)
            <div style="font-size:12px;color:#94a3b8;margin-bottom:8px;"><i class="fas fa-calendar" style="font-size:10px;"></i> {{ $item->published_year }}</div>
            @endif
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;">
                <span class="badge badge-info">{{ ucfirst($item->type) }}</span>
                @if($item->genre)<span class="badge badge-secondary">{{ $item->genre }}</span>@endif
                <span class="{{ $item->available_copies > 0 ? 'badge-success' : 'badge-danger' }} badge">
                    {{ $item->available_copies > 0 ? 'Available' : 'N/A' }}
                </span>
            </div>
            @if($item->description)
            <p style="font-size:12px;color:#64748b;margin-bottom:12px;line-height:1.5;">{{ Str::limit($item->description, 80) }}</p>
            @endif
            <div style="display:flex;gap:8px;">
                <form method="POST" action="{{ route('user.add-to-reading', $item->id) }}" style="flex:1;">
                    @csrf
                    <button class="btn btn-primary btn-sm" style="width:100%;"><i class="fas fa-book-open"></i> Read</button>
                </form>
                <form method="POST" action="{{ route('user.add-to-wishlist', $item->id) }}">
                    @csrf
                    <button class="btn btn-outline btn-sm"><i class="fas fa-heart"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:60px;color:#94a3b8;">
        <i class="fas fa-search" style="font-size:48px;display:block;margin-bottom:16px;"></i>
        No items found. Try different filters.
    </div>
    @endforelse
</div>
<div style="margin-top:24px;">{{ $items->links() }}</div>
@endsection
