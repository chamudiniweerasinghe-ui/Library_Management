@extends('layouts.app')
@section('title', 'Request a Book')
@section('page-title', 'Request a Book')

@section('sidebar-nav')
<div class="nav-section">Main</div>
<div class="nav-item"><a href="{{ route('user.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></div>
<div class="nav-item"><a href="{{ route('user.browse') }}"><i class="fas fa-search"></i> Browse Library</a></div>
<div class="nav-section">My Library</div>
<div class="nav-item"><a href="{{ route('user.reading') }}"><i class="fas fa-book-open"></i> Currently Reading</a></div>
<div class="nav-item"><a href="{{ route('user.completed') }}"><i class="fas fa-check-circle"></i> Completed</a></div>
<div class="nav-item"><a href="{{ route('user.wishlist') }}"><i class="fas fa-heart"></i> Wishlist</a></div>
<div class="nav-section">Requests</div>
<div class="nav-item"><a href="{{ route('user.requests') }}"><i class="fas fa-paper-plane"></i> My Requests</a></div>
<div class="nav-item"><a href="{{ route('user.request.create') }}" class="active"><i class="fas fa-plus-circle"></i> Request a Book</a></div>
@endsection

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-title"><i class="fas fa-paper-plane" style="color:#4f46e5;"></i> Submit New Request</div>
        <form method="POST" action="{{ route('user.request.store') }}">
            @csrf
            <div class="form-group">
                <label>Book / Article Title *</label>
                <input type="text" name="title" placeholder="Enter the title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" placeholder="Author name" value="{{ old('author') }}">
            </div>
            <div class="form-group">
                <label>Type *</label>
                <select name="type">
                    @foreach(['book','article','paper','magazine','journal','ebook'] as $t)
                        <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Reason for Request</label>
                <textarea name="reason" rows="4" placeholder="Why do you need this item?">{{ old('reason') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Request</button>
        </form>
    </div>

    <div>
        <div class="card">
            <div class="card-title"><i class="fas fa-history" style="color:#f59e0b;"></i> My Previous Requests</div>
            @forelse($requests as $req)
            <div style="padding:14px;border:1px solid #f1f5f9;border-radius:10px;margin-bottom:12px;">
                <div style="font-weight:600;font-size:14px;color:#1e293b;">{{ $req->title }}</div>
                <div style="font-size:12px;color:#64748b;margin:4px 0;">{{ $req->author ?? 'Unknown Author' }} • {{ ucfirst($req->type) }}</div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
                    <span class="badge {{ $req->status === 'fulfilled' ? 'badge-success' : ($req->status === 'rejected' ? 'badge-danger' : ($req->status === 'approved' ? 'badge-info' : 'badge-warning')) }}">
                        {{ ucfirst($req->status) }}
                    </span>
                    <span style="font-size:11px;color:#94a3b8;">{{ $req->created_at->diffForHumans() }}</span>
                </div>
                @if($req->admin_note)
                <div style="font-size:12px;color:#475569;margin-top:8px;padding:8px;background:#f8fafc;border-radius:6px;">
                    <i class="fas fa-comment"></i> {{ $req->admin_note }}
                </div>
                @endif
            </div>
            @empty
            <p style="color:#94a3b8;text-align:center;padding:20px;">No requests yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
