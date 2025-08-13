<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportTicket;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::where('client_id', Auth::user()->client->id ?? null)
                    ->latest()
                    ->paginate(10);

        return view('client.support.index', compact('tickets'));
    }

        public function show(SupportTicket $ticket)
    {
        // Ensure the client can only see their own ticket
        if ($ticket->client_id !== Auth::user()->client->id) {
            abort(403);
        }

        $ticket->load(['replies.user']); // Load replies with user (admin or client)

        return view('client.support.show', compact('ticket'));
    }

        // Add this method to handle client replies
    public function reply(Request $request, SupportTicket $ticket)
    {
        // Make sure the ticket belongs to the logged-in client
        abort_unless($ticket->client_id == auth()->user()->client->id, 403);

        $request->validate([
            'message' => 'required|string',
        ]);

        \App\Models\SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        // Optionally update ticket status (if you want)
        if ($ticket->status == 'closed') {
            $ticket->update(['status' => 'pending']);
        }

        return back()->with('success', 'Reply sent successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        SupportTicket::create([
            'client_id' => Auth::user()->client->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'open',
        ]);

        return redirect()->route('client.support.index')->with('success', 'Support request submitted successfully!');
    }
}
