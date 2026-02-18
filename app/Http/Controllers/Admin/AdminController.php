<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LibraryItem;
use App\Models\User;
use App\Models\BookRequest;
use App\Models\ReadingProgress;
use App\Models\EmailBroadcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_items'     => LibraryItem::count(),
            'total_users'     => User::where('role', 'user')->count(),
            'active_readers'  => ReadingProgress::where('status', 'reading')->distinct('user_id')->count(),
            'pending_requests'=> BookRequest::where('status', 'pending')->count(),
        ];

        $mostRead = LibraryItem::withCount(['readingProgress as reading_count'])->orderByDesc('reading_count')->take(8)->get();
        $typeStats    = LibraryItem::selectRaw('type, count(*) as count')->groupBy('type')->pluck('count', 'type');
        $recentUsers  = User::where('role', 'user')->latest()->take(8)->get();
        $pendingRequests = BookRequest::with('user')->where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'mostRead', 'typeStats', 'recentUsers', 'pendingRequests'));
    }

    // ---- Library Items ----
    public function items(Request $request)
    {
        $query = LibraryItem::query();
        if ($request->search) $query->where('title', 'like', "%{$request->search}%")->orWhere('author', 'like', "%{$request->search}%");
        if ($request->type) $query->where('type', $request->type);
        $items = $query->latest()->paginate(15)->withQueryString();
        return view('admin.items.index', compact('items'));
    }

    public function createItem()
    {
        return view('admin.items.form');
    }

    public function storeItem(Request $request)
    {
        $request->validate(['title' => 'required', 'author' => 'required', 'type' => 'required']);
        LibraryItem::create($request->only([
            'title','author','isbn','type','genre','description','publisher',
            'published_year','total_copies','available_copies','language','pages','status'
        ]));
        return redirect()->route('admin.items.index')->with('success', 'Item added successfully!');
    }

    public function editItem($id)
    {
        $item = LibraryItem::findOrFail($id);
        return view('admin.items.form', compact('item'));
    }

    public function updateItem(Request $request, $id)
    {
        $item = LibraryItem::findOrFail($id);
        $item->update($request->only([
            'title','author','isbn','type','genre','description','publisher',
            'published_year','total_copies','available_copies','language','pages','status'
        ]));
        return redirect()->route('admin.items.index')->with('success', 'Item updated!');
    }

    public function destroyItem($id)
    {
        LibraryItem::findOrFail($id)->delete();
        return back()->with('success', 'Item deleted.');
    }

    // ---- Users ----
    public function users()
    {
        $users = User::where('role', 'user')->withCount('readingProgress')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // ---- Book Requests ----
    public function requests()
    {
        $requests = BookRequest::with('user')->latest()->paginate(15);
        return view('admin.requests', compact('requests'));
    }

    public function updateRequest(Request $request, $id)
    {
        $req = BookRequest::findOrFail($id);
        $req->update(['status' => $request->status, 'admin_note' => $request->admin_note]);
        return back()->with('success', 'Request status updated!');
    }

    // ---- Notifications ----
    public function notifications()
    {
        $users      = User::where('role', 'user')->get();
        $broadcasts = EmailBroadcast::latest()->take(10)->get();
        return view('admin.notifications', compact('users', 'broadcasts'));
    }

    public function sendNotification(Request $request)
    {
        $request->validate(['subject' => 'required', 'message' => 'required', 'recipients' => 'required']);

        $recipients = $request->recipients === 'all'
            ? User::where('role', 'user')->get()
            : User::whereIn('id', $request->user_ids ?? [])->get();

        foreach ($recipients as $user) {
            // Send email using Laravel's built-in mailer
            Mail::raw($request->message, function($msg) use ($user, $request) {
                $msg->to($user->email, $user->name)->subject($request->subject);
            });
        }

        EmailBroadcast::create([
            'admin_id'      => auth()->id(),
            'subject'       => $request->subject,
            'message'       => $request->message,
            'recipients'    => $request->recipients,
            'recipient_ids' => $request->recipients === 'specific' ? json_encode($request->user_ids) : null,
            'sent_at'       => now(),
        ]);

        return back()->with('success', "Email sent to {$recipients->count()} user(s)!");
    }
}
