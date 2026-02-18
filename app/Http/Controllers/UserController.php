<?php

namespace App\Http\Controllers;

use App\Models\LibraryItem;
use App\Models\BookRequest;
use App\Models\ReadingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $user  = Auth::user();
        $prefs = $user->preferences ?? [];
        if (is_string($prefs)) $prefs = json_decode($prefs, true) ?? [];

        $stats = [
            'reading'   => ReadingProgress::where('user_id', $user->id)->where('status', 'reading')->count(),
            'completed' => ReadingProgress::where('user_id', $user->id)->where('status', 'completed')->count(),
            'wishlist'  => ReadingProgress::where('user_id', $user->id)->where('status', 'wishlist')->count(),
            'requests'  => BookRequest::where('user_id', $user->id)->count(),
        ];

        $currentlyReading = ReadingProgress::with('libraryItem')
            ->where('user_id', $user->id)->where('status', 'reading')
            ->latest()->take(5)->get();

        $readIds     = ReadingProgress::where('user_id', $user->id)->pluck('library_item_id');
        $suggestions = LibraryItem::where('status', 'active')->whereNotIn('id', $readIds)
            ->when(!empty($prefs), fn($q) => $q->whereIn('genre', $prefs))->take(5)->get();

        if ($suggestions->isEmpty()) {
            $suggestions = LibraryItem::where('status', 'active')->whereNotIn('id', $readIds)->take(5)->get();
        }

        $libraryItems = LibraryItem::where('status', 'active')->latest()->take(12)->get();

        return view('user.dashboard', compact('stats', 'currentlyReading', 'suggestions', 'libraryItems'));
    }

    public function browse(Request $request)
    {
        $query = LibraryItem::where('status', 'active');
        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%"));
        }
        if ($request->type)  $query->where('type', $request->type);
        if ($request->genre) $query->where('genre', $request->genre);

        $items  = $query->latest()->paginate(16)->withQueryString();
        $genres = LibraryItem::where('status', 'active')->distinct()->whereNotNull('genre')->pluck('genre');
        return view('user.browse', compact('items', 'genres'));
    }

    public function addToReading(Request $request, $id)
    {
        $item     = LibraryItem::findOrFail($id);
        $existing = ReadingProgress::where('user_id', Auth::id())->where('library_item_id', $id)->first();
        if ($existing) {
            if ($existing->status !== 'reading') $existing->update(['status' => 'reading', 'started_at' => now()]);
            return back()->with('success', 'Added to reading list!');
        }
        ReadingProgress::create(['user_id' => Auth::id(), 'library_item_id' => $id, 'status' => 'reading', 'progress_percent' => 0, 'started_at' => now()]);
        return back()->with('success', '"' . $item->title . '" added to reading list!');
    }

    public function addToWishlist(Request $request, $id)
    {
        $item = LibraryItem::findOrFail($id);
        ReadingProgress::firstOrCreate(['user_id' => Auth::id(), 'library_item_id' => $id], ['status' => 'wishlist']);
        return back()->with('success', '"' . $item->title . '" added to wishlist!');
    }

    public function reading()
    {
        $items = ReadingProgress::with('libraryItem')->where('user_id', Auth::id())->where('status', 'reading')->latest()->paginate(12);
        return view('user.list', ['items' => $items, 'listTitle' => 'Currently Reading', 'icon' => 'book-open']);
    }

    public function completed()
    {
        $items = ReadingProgress::with('libraryItem')->where('user_id', Auth::id())->where('status', 'completed')->latest()->paginate(12);
        return view('user.list', ['items' => $items, 'listTitle' => 'Completed Books', 'icon' => 'check-circle']);
    }

    public function wishlist()
    {
        $items = ReadingProgress::with('libraryItem')->where('user_id', Auth::id())->where('status', 'wishlist')->latest()->paginate(12);
        return view('user.list', ['items' => $items, 'listTitle' => 'My Wishlist', 'icon' => 'heart']);
    }

    public function showUpdateProgress($id)
    {
        $progress = ReadingProgress::with('libraryItem')->where('user_id', Auth::id())->findOrFail($id);
        return view('user.update_progress', compact('progress'));
    }

    public function updateProgress(Request $request, $id)
    {
        $progress = ReadingProgress::where('user_id', Auth::id())->findOrFail($id);
        $request->validate(['progress_percent' => 'required|integer|min:0|max:100']);
        $data = ['progress_percent' => $request->progress_percent, 'current_page' => $request->current_page, 'rating' => $request->rating, 'review' => $request->review, 'status' => $request->status ?? $progress->status];
        if ($request->progress_percent >= 100 || $request->status === 'completed') {
            $data['status'] = 'completed';
            $data['completed_at'] = now();
        }
        $progress->update($data);
        return redirect()->route('user.reading')->with('success', 'Progress updated!');
    }

    public function requests()
    {
        $requests = BookRequest::where('user_id', Auth::id())->latest()->get();
        return view('user.request', compact('requests'));
    }

    public function requestCreate()
    {
        $requests = BookRequest::where('user_id', Auth::id())->latest()->take(10)->get();
        return view('user.request', compact('requests'));
    }

    public function requestStore(Request $request)
    {
        $request->validate(['title' => 'required|string|max:191', 'type' => 'required']);
        BookRequest::create(['user_id' => Auth::id(), 'title' => $request->title, 'author' => $request->author, 'type' => $request->type, 'reason' => $request->reason]);
        return back()->with('success', 'Book request submitted!');
    }
}
