<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('movie')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Menggunakan Collection method sum() (Sesi 9)
        $totalTickets = $tickets->sum('quantity');
        $totalSpent = $tickets->sum('total_price');

        return view('tickets.index', compact('tickets', 'totalTickets', 'totalSpent'));
    }

    public function store(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'show_date' => 'required|date|after_or_equal:today',
            'show_time' => 'required|in:13:00,16:00,19:00,21:30',
            'quantity' => 'required|integer|min:1|max:5',
        ]);

        // Hitung total di server agar tidak bisa dimanipulasi dari client
        $totalPrice = $movie->price * $validated['quantity'];

        do {
            $bookingCode = 'TIX-' . strtoupper(Str::random(6));
        } while (Ticket::where('booking_code', $bookingCode)->exists());

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'movie_id' => $movie->id,
            'booking_code' => $bookingCode,
            'show_date' => $validated['show_date'],
            'show_time' => $validated['show_time'],
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'Paid',
        ]);

        return redirect()
            ->route('tickets.complete', $ticket)
            ->with('pesan', 'Pembelian tiket berhasil!');
    }

    public function complete(Ticket $ticket)
    {
        abort_if($ticket->user_id !== Auth::id(), 403);

        $ticket->load('movie');

        return view('tickets.complete', compact('ticket'));
    }

    public function destroy(Ticket $ticket)
    {
        abort_if($ticket->user_id !== Auth::id(), 403);

        $bookingCode = $ticket->booking_code;
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('pesan', "Tiket {$bookingCode} berhasil dibatalkan.");
    }
}
