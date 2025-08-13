<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ClientService;
use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ClientServiceController extends Controller
{
    /**
     * Display all client services
     */
    public function index()
    {
        $client = Auth::user()->client;

        // Auto-create client if not exists
        if (!$client) {
            $client = Client::create([
                'user_id' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'address' => 'Not specified',
                'category_id' => 1,
                'activity_id' => 1
            ]);
        }

        $clientServices = $client->clientServices()
            ->with(['service', 'latestInvoice'])
            ->latest()
            ->paginate(10);

        return view('client.services.index', compact('clientServices'));
    }

    /**
     * Show create service form
     */
    public function create()
    {
        $services = Service::select(
                'id','service','type','subtype',
                'renew_type','price','mensual_price','trimestre_price'
            )
            ->orderBy('service')
            ->get()
            ->map(function($s) {
                $fullName = $s->service;
                if ($s->type) $fullName .= ' - ' . $s->type;
                if ($s->subtype) $fullName .= ' (' . $s->subtype . ')';
                $s->full_name = $fullName;
                return $s;
            });

        return view('client.services.create', compact('services'));
    }

    /**
     * Store a new client service and create invoice
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:255',
            'date_renew' => 'required|date|after_or_equal:today',
            'renew_type' => 'required|in:annual,mensual,trimestre',
            'notes' => 'nullable|string',
        ]);

        $service = Service::findOrFail($request->service_id);
        $dateRenew = Carbon::parse($request->date_renew);

        // Calculate expiration based on selected cycle
        $dateExpiration = $this->calculateExpiration($dateRenew, $request->renew_type);

        // Ensure client exists
        $client = Auth::user()->client ?? Client::create([
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'address' => 'Not specified',
            'category_id' => 1,
            'activity_id' => 1
        ]);

        // Create the client service
        $clientService = ClientService::create([
            'client_id' => $client->id,
            'service_id' => $service->id,
            'name' => $request->name,
            'date_creation' => now(),
            'date_renew' => $dateRenew,
            'date_expiration' => $dateExpiration,
            'renew_type' => $request->renew_type,  // ✅ store user's choice
            'paid' => false,
            'action' => 'Renewed',
            'notes' => $request->notes,
            'subtype' => $request->input('subtype', null),
        ]);

        // Create corresponding invoice
        $this->createInvoice($clientService);

        return redirect()->route('client.services.index')
                         ->with('success', 'Service and invoice created successfully!');
    }

    /**
     * Show service details
     */
    public function show($id)
    {
        $clientService = ClientService::where('id', $id)
            ->whereHas('client', fn($q) => $q->where('user_id', Auth::id()))
            ->with(['service', 'client', 'latestInvoice', 'invoices'])
            ->firstOrFail();

        return view('client.services.show', compact('clientService'));
    }

    /**
     * Show renew form
     */
    public function renew($id)
    {
        $clientService = ClientService::where('id', $id)
            ->whereHas('client', fn($q) => $q->where('user_id', Auth::id()))
            ->with('service')
            ->firstOrFail();

        return view('client.services.renew', compact('clientService'));
    }

    /**
     * Handle service renewal
     */
    public function renewUpdate(Request $request, $id)
    {
        $clientService = ClientService::where('id', $id)
            ->whereHas('client', fn($q) => $q->where('user_id', Auth::id()))
            ->with('service')
            ->firstOrFail();

        $validated = $request->validate([
            'date_renew' => 'required|date|after_or_equal:today',
            'renew_type' => 'required|in:annual,mensual,trimestre',
        ]);

        $dateRenew = Carbon::parse($request->date_renew);
        $dateExpiration = $this->calculateExpiration($dateRenew, $request->renew_type);

        $clientService->update([
            'date_renew' => $dateRenew,
            'date_expiration' => $dateExpiration,
            'renew_type' => $request->renew_type,
            'action' => 'Renewed',
            'subtype' => $request->subtype ?? $clientService->subtype,
        ]);

        $this->createInvoice($clientService);

        return redirect()->route('client.services.index')
                         ->with('success', 'Service renewed successfully!');
    }

    /**
     * Centralized Invoice Creation
     */
    private function createInvoice(ClientService $clientService)
    {
        $amount = $this->calculateAmount($clientService);

        Invoice::create([
            'client_service_id' => $clientService->id,
            'amount' => $amount,
            'issued_at' => now(),
            'due_at' => now()->addDays(7),
            'status' => 'unpaid',
        ]);
    }

    /**
     * Centralized Pricing Logic
     */
    private function calculateAmount(ClientService $clientService): float
    {
        $service = $clientService->service;
        $cycle = $clientService->renew_type;

        return match ($cycle) {
            'annual' => (float) $service->price,
            'mensual' => (float) ($service->mensual_price ?? $service->price / 12 * 1.2),
            'trimestre' => (float) ($service->trimestre_price ?? $service->price / 4 * 1.1),
            default => (float) $service->price,
        };
    }

    /**
     * Calculate Expiration Date
     */
    private function calculateExpiration(Carbon $startDate, string $cycle): Carbon
    {
        return match ($cycle) {
            'annual' => $startDate->copy()->addYear(),
            'mensual' => $startDate->copy()->addMonth(),
            'trimestre' => $startDate->copy()->addMonths(3),
            default => $startDate->copy()->addYear(),
        };
    }
}
