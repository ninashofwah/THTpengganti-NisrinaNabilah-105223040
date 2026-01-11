<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;

class TicketController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        
        if ($user->is_admin) {
            $tickets = Ticket::with('category', 'user')->get();
        } else {
            $tickets = Ticket::where('user_id', $user->id)->with('category')->get();
        }

        return view('tickets.index', compact('tickets'));
    }

    
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'location' => 'required',
            'image' => 'required|image|mimes:jpg,png|max:2048', 
        ]);

        
        $path = $request->file('image')->store('tickets', 'public');

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'image_path' => $path,
            'status' => 'Pending', 
        ]);

        return redirect()->route('tickets.index')->with('success', 'Laporan berhasil terkirim!');
    }

    public function show(Ticket $ticket)
    {
        
        return view('tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
{

    if (!auth()->user()->is_admin) {
        abort(403, 'Akses ditolak. Anda bukan Admin.');
    }

    $request->validate([
        'status' => 'required|in:Pending,In Progress,Resolved'
    ]);

    $ticket->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Status laporan berhasil diperbarui!');
}
}