@extends('layouts.app')
@section('title', isset($item) ? 'Edit Item' : 'Add New Item')
@section('page-title', isset($item) ? 'Edit Library Item' : 'Add New Library Item')

@section('sidebar-nav')
<div class="nav-section">Overview</div>
<div class="nav-item"><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></div>
<div class="nav-section">Library</div>
<div class="nav-item"><a href="{{ route('admin.items.index') }}"><i class="fas fa-book"></i> Manage Items</a></div>
<div class="nav-item"><a href="{{ route('admin.items.create') }}" class="{{ !isset($item) ? 'active' : '' }}"><i class="fas fa-plus-circle"></i> Add New Item</a></div>
<div class="nav-section">Users</div>
<div class="nav-item"><a href="{{ route('admin.users') }}"><i class="fas fa-users"></i> All Users</a></div>
<div class="nav-item"><a href="{{ route('admin.requests') }}"><i class="fas fa-inbox"></i> Book Requests</a></div>
<div class="nav-section">Communication</div>
<div class="nav-item"><a href="{{ route('admin.notifications') }}"><i class="fas fa-envelope"></i> Send Notifications</a></div>
@endsection

@section('content')
<div style="max-width:800px;">
    <div class="card">
        <div class="card-title"><i class="fas fa-{{ isset($item) ? 'edit' : 'plus-circle' }}" style="color:#4f46e5;"></i> {{ isset($item) ? 'Edit' : 'Add New' }} Library Item</div>
        <form method="POST" action="{{ isset($item) ? route('admin.items.update', $item->id) : route('admin.items.store') }}">
            @csrf
            @if(isset($item)) @method('PUT') @endif
            <div class="grid-2">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title', $item->title ?? '') }}" required placeholder="Item title">
                </div>
                <div class="form-group">
                    <label>Author *</label>
                    <input type="text" name="author" value="{{ old('author', $item->author ?? '') }}" required placeholder="Author name">
                </div>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label>Type *</label>
                    <select name="type">
                        @foreach(['book','article','paper','magazine','journal','ebook'] as $t)
                            <option value="{{ $t }}" {{ old('type', $item->type ?? 'book') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre</label>
                    <input type="text" name="genre" value="{{ old('genre', $item->genre ?? '') }}" placeholder="Fiction, Science...">
                </div>
                <div class="form-group">
                    <label>Language</label>
                    <input type="text" name="language" value="{{ old('language', $item->language ?? 'English') }}" placeholder="English">
                </div>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $item->isbn ?? '') }}" placeholder="ISBN number">
                </div>
                <div class="form-group">
                    <label>Publisher</label>
                    <input type="text" name="publisher" value="{{ old('publisher', $item->publisher ?? '') }}">
                </div>
                <div class="form-group">
                    <label>Published Year</label>
                    <input type="number" name="published_year" value="{{ old('published_year', $item->published_year ?? '') }}" placeholder="2024">
                </div>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label>Total Copies</label>
                    <input type="number" name="total_copies" value="{{ old('total_copies', $item->total_copies ?? 1) }}" min="1">
                </div>
                <div class="form-group">
                    <label>Available Copies</label>
                    <input type="number" name="available_copies" value="{{ old('available_copies', $item->available_copies ?? 1) }}" min="0">
                </div>
                <div class="form-group">
                    <label>Pages</label>
                    <input type="number" name="pages" value="{{ old('pages', $item->pages ?? '') }}" placeholder="Number of pages">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Brief description...">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active" {{ old('status', $item->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $item->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ isset($item) ? 'Update' : 'Add' }} Item</button>
                <a href="{{ route('admin.items.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
