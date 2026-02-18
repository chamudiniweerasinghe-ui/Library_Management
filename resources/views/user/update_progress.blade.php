@extends('layouts.app')
@section('title', 'Update Reading Progress')
@section('page-title', 'Update Reading Progress')

@section('sidebar-nav')
<div class="nav-section">Main</div>
<div class="nav-item"><a href="{{ route('user.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></div>
<div class="nav-item"><a href="{{ route('user.browse') }}"><i class="fas fa-search"></i> Browse Library</a></div>
<div class="nav-section">My Library</div>
<div class="nav-item"><a href="{{ route('user.reading') }}" class="active"><i class="fas fa-book-open"></i> Currently Reading</a></div>
<div class="nav-item"><a href="{{ route('user.completed') }}"><i class="fas fa-check-circle"></i> Completed</a></div>
<div class="nav-item"><a href="{{ route('user.wishlist') }}"><i class="fas fa-heart"></i> Wishlist</a></div>
<div class="nav-section">Requests</div>
<div class="nav-item"><a href="{{ route('user.requests') }}"><i class="fas fa-paper-plane"></i> My Requests</a></div>
<div class="nav-item"><a href="{{ route('user.request.create') }}"><i class="fas fa-plus-circle"></i> Request a Book</a></div>
@endsection

@section('content')
<div style="max-width:600px;">
    <div class="card">
        <div style="display:flex;gap:20px;align-items:center;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid #f1f5f9;">
            <div style="width:70px;height:90px;background:linear-gradient(135deg,#4f46e5,#06b6d4);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;">
                {{ $progress->libraryItem->type === 'book' ? '📚' : ($progress->libraryItem->type === 'paper' ? '📄' : '📰') }}
            </div>
            <div>
                <h2 style="font-size:20px;font-weight:700;color:#1e293b;margin-bottom:4px;">{{ $progress->libraryItem->title }}</h2>
                <p style="color:#64748b;font-size:14px;">{{ $progress->libraryItem->author }}</p>
                <span class="badge badge-info" style="margin-top:6px;display:inline-block;">{{ ucfirst($progress->libraryItem->type) }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('user.update-progress', $progress->id) }}">
            @csrf
            <div class="form-group">
                <label>Reading Status</label>
                <select name="status">
                    <option value="reading"   {{ $progress->status === 'reading'   ? 'selected' : '' }}>Currently Reading</option>
                    <option value="completed" {{ $progress->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="dropped"   {{ $progress->status === 'dropped'   ? 'selected' : '' }}>Dropped</option>
                    <option value="wishlist"  {{ $progress->status === 'wishlist'  ? 'selected' : '' }}>Move to Wishlist</option>
                </select>
            </div>

            <div class="form-group">
                <label>Progress: <span id="pct-label">{{ $progress->progress_percent }}%</span></label>
                <input type="range" name="progress_percent" id="progress-range"
                    value="{{ $progress->progress_percent }}" min="0" max="100"
                    oninput="document.getElementById('pct-label').textContent=this.value+'%'"
                    style="padding:0;height:6px;cursor:pointer;accent-color:#4f46e5;">
                <div class="progress-bar" style="margin-top:8px;">
                    <div class="progress-fill" id="progress-fill" style="width:{{ $progress->progress_percent }}%;"></div>
                </div>
            </div>

            @if($progress->libraryItem->pages)
            <div class="form-group">
                <label>Current Page (of {{ $progress->libraryItem->pages }})</label>
                <input type="number" name="current_page" value="{{ $progress->current_page }}"
                    min="0" max="{{ $progress->libraryItem->pages }}" placeholder="Page number">
            </div>
            @endif

            <div class="form-group">
                <label>Your Rating</label>
                <select name="rating">
                    <option value="">No rating yet</option>
                    @for($i=1;$i<=5;$i++)
                    <option value="{{ $i }}" {{ $progress->rating == $i ? 'selected' : '' }}>
                        {{ str_repeat('⭐', $i) }} ({{ $i }}/5)
                    </option>
                    @endfor
                </select>
            </div>

            <div class="form-group">
                <label>Review / Notes</label>
                <textarea name="review" rows="4" placeholder="Your thoughts on this item...">{{ $progress->review }}</textarea>
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Progress</button>
                <a href="{{ route('user.reading') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('progress-range').addEventListener('input', function() {
    document.getElementById('progress-fill').style.width = this.value + '%';
});
</script>
@endpush
