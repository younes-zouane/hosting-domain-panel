<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientServiceRequest;
use App\Http\Requests\UpdateClientServiceRequest;
use App\Models\ClientService;
use App\Models\Client;
use App\Models\Service;
use App\Models\Invoice;
use Carbon\Carbon;

class ClientServiceController extends Controller
{
    public function index()
    {
        $clientServices = ClientService::with(['client', 'service', 'latestInvoice'])->paginate(10);
        return view('admin.client_services.index', compact('clientServices'));
    }

    public function create()
    {
        $clients = Client::all();
        // Select required fields, subtype included if you have it
        $services = Service::select('id', 'service', 'type', 'subtype', 'price', 'mensual_price', 'trimestre_price')->get();
        return view('admin.client_services.create', compact('clients', 'services'));
    }

    public function store(StoreClientServiceRequest $request)
    {
        $data = $request->validated();

        $dateRenew = Carbon::parse($data['date_renew']);
        $renewType = $data['renew_type'];

        // Calculate expiration date based on form input
        $data['date_expiration'] = $this->calculateExpirationDate($renewType, $dateRenew);

        $clientService = ClientService::create($data);

        $this->createInvoice($clientService);

        return redirect()->route('admin.client-services.index')
                         ->with('success', 'Client Service added successfully.');
    }

    public function edit(ClientService $clientService)
    {
        $clients = Client::all();
        $services = Service::select('id', 'service', 'type', 'subtype', 'price', 'mensual_price', 'trimestre_price')->get();
        return view('admin.client_services.edit', compact('clientService', 'clients', 'services'));
    }

    public function update(UpdateClientServiceRequest $request, ClientService $clientService)
    {
        $data = $request->validated();

        $dateRenew = Carbon::parse($data['date_renew']);
        $renewType = $data['renew_type'];

        $data['date_expiration'] = $this->calculateExpirationDate($renewType, $dateRenew);

        $clientService->update($data);

        $this->createInvoice($clientService);

        return redirect()->route('admin.client-services.index')
                         ->with('success', 'Client Service updated successfully.');
    }

    public function destroy(ClientService $clientService)
    {
        $clientService->delete();
        return redirect()->route('admin.client-services.index')
                         ->with('success', 'Client Service deleted.');
    }

    public function show($id)
    {
        $clientService = ClientService::with(['client', 'service'])->findOrFail($id);
        return view('admin.client_services.show', compact('clientService'));
    }

    private function calculateExpirationDate(string $renewType, Carbon $dateRenew): Carbon
    {
        return match ($renewType) {
            'annual' => $dateRenew->copy()->addYear(),
            'mensual' => $dateRenew->copy()->addMonth(),
            'trimestre' => $dateRenew->copy()->addMonths(3),
            default => $dateRenew->copy()->addYear(),
        };
    }

    private function createInvoice(ClientService $clientService): void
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

    private function calculateAmount(ClientService $clientService): float
    {
        $service = $clientService->service;
        $cycle = $clientService->renew_type;

        return match ($cycle) {
            'annual' => $service->price,
            'trimestre' => $service->trimestre_price,
            'mensual' => $service->mensual_price,
            default => $service->price,
        };
    }
}
