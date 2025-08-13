<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ClientService;
use App\Models\Client;
use App\Models\User;
use App\Models\Invoice;
use App\Notifications\ClientPaidInvoice;
use Illuminate\Http\Request;


class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['clientService.service'])
            ->whereHas('clientService.client', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->select('invoices.*')
            ->joinSub(
                Invoice::selectRaw('MAX(id) as latest_id')
                    ->groupBy('client_service_id'),
                'latest',
                'invoices.id',
                '=',
                'latest.latest_id'
            )
            ->latest()
            ->paginate(10);

        return view('client.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $user = Auth::user();

        // If user is client, check ownership
        if ($user->isClient() && $invoice->clientService->client->user_id != $user->id) {
            abort(403);
        }

        // Admins can view all invoices
        return view('client.invoices.show', [
            'invoice' => $invoice->load(['clientService.service', 'clientService.client'])
        ]);
    }


    public function pay(Request $request, Invoice $invoice)
    {
        // Ensure invoice belongs to logged-in client
        abort_unless($invoice->clientService->client->user_id == Auth::id(), 403);

        // Validate input amount
        $request->validate([
            'pay_amount' => ['required', 'numeric', 'min:' . $invoice->amount],
        ], [
            'pay_amount.min' => 'The amount entered is less than the invoice total of $' . number_format($invoice->amount, 2),
        ]);

        // Mark invoice as paid
        $invoice->update(['status' => 'paid']);
        $invoice->clientService->update(['paid' => true]);

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ClientPaidInvoice($invoice));
        }

        return redirect()
            ->route('client.invoices.show', $invoice->id)
            ->with('success', 'Invoice marked as paid successfully!');
    }

    public function history()
    {
        $invoices = Invoice::with(['clientService.service'])
            ->whereHas('clientService.client', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(10);

        return view('client.invoices.history', compact('invoices'));
    }
}
