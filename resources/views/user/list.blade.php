@extends('layouts.app')
@section('title', $listTitle)
@section('page-title', $listTitle)

@section('sidebar-nav')
<div class="nav-section">Main</div>
<div class="nav-item"><a href="{{ route('user.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></div>
<div class="nav-item"><a href="{{ route('user.browse') }}"><i class="fas fa-search"></i> Browse Library</a></div>
<div class="nav-section">My Library</div>
<div class="nav-item"><a href="{{ route('user.reading') }}" class="{{ request()->routeIs('user.reading') ? 'active' : '' }}"><i class="fas fa-book-open"></i> Currently Reading</a></div>
<div class="nav-item"><a href="{{ route('user.completed') }}" class="{{ request()->routeIs('user.completed') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Completed</a></div>
<div class="nav-item"><a href="{{ route('user.wishlist') }}" class="{{ request()->routeIs('user.wishlist') ? 'active' : '' }}"><i class="fas fa-heart"></i> Wishlist</a></div>
<div class="nav-section">Requests</div>
<div class="nav-item"><a href="{{ route('user.requests') }}"><i class="fas fa-paper-plane"></i> My Requests</a></div>
<div class="nav-item"><a href="{{ route('user.request.create') }}"><i class="fas fa-plus-circle"></i> Request a Book</a></div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
    @forelse($items as $progress)
    @php $item = $progress->libraryItem; @endphp
    <div class="card" style="padding:0;overflow:hidden;">
        <div style="height:100px;background:linear-gradient(135deg,#4f46e5,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:40px;">
            {{ $item->type === 'book' ? '📚' : ($item->type === 'paper' ? '📄' : '📰') }}
        </div>
        <div style="padding:18px;">
            <div style="font-weight:600;font-size:15px;color:#1e293b;margin-bottom:4px;">{{ $item->title }}</div>
            <div style="font-size:13px;color:#64748b;margin-bottom:12px;">{{ $item->author }}</div>
            @if($progress->status === 'reading')
            <div style="margin-bottom:12px;">
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;">
                    <span>Progress</span><span>{{ $progress->progress_percent }}%</span>
                </div>
                <div class="progress-bar"><div class="progress-fill" style="width:{{ $progress->progress_percent }}%;"></div></div>
            </div>
            <form method="POST" action="{{ route('user.update-progress', $progress->id) }}" style="display:flex;gap:8px;">
                @csrf
                <input type="number" name="progress_percent" value="{{ $progress->progress_percent }}" min="0" max="100" style="width:80px;padding:6px 10px;font-size:13px;">
                <button class="btn btn-primary btn-sm" style="flex:1;">Update %</button>
            </form>
            @elseif($progress->status === 'completed')
            <div style="display:flex;align-items:center;gap:8px;">
                <span class="badge badge-success"><i class="fas fa-check"></i> Completed</span>
                @if($progress->completed_at)
                <span style="font-size:12px;color:#94a3b8;">{{ $progress->completed_at->format('M d, Y') }}</span>
                @endif
            </div>
            @else
            <span class="badge badge-warning"><i class="fas fa-heart"></i> In Wishlist</span>
            <form method="POST" action="{{ route('user.add-to-reading', $item->id) }}" style="margin-top:10px;">
                @csrf
                <button class="btn btn-primary btn-sm" style="width:100%;">Start Reading</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:60px;color:#94a3b8;">
        <i class="fas fa-{{ $icon ?? 'book' }}" style="font-size:48px;display:block;margin-bottom:16px;"></i>
        No items here yet. <a href="{{ route('user.browse') }}">Browse the library</a>
    </div>
    @endforelse
</div>
<div style="margin-top:20px;">{{ $items->links() }}</div>
@endsection
