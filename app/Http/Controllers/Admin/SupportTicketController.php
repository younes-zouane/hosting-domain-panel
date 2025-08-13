<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportReply;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::with('client')
                    ->latest()
                    ->paginate(10);

        return view('admin.support.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['client', 'replies.user']);
        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        SupportReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        // Update ticket status to pending if it was open
        if ($ticket->status == 'open') {
            $ticket->update(['status' => 'pending']);
        }

        return back()->with('success', 'Reply sent successfully!');
    }

    public function destroy(SupportTicket $ticket)
    {
        $ticket->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Support ticket deleted successfully.');
    }


    public function close(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed successfully!');
    }
}
