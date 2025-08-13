<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ClientService;
use App\Models\Client;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $client = Auth::user()->client;
        
        if (!$client) {
            // Handle case where user doesn't have a client record
            return redirect()->route('profile.edit')
                ->with('error', 'Please complete your client profile first');
        }

        $activeServicesCount = ClientService::where('client_id', $client->id)
            ->where('paid', true)
            ->count();

        $renewalsCount = ClientService::where('client_id', $client->id)
            ->where('date_expiration', '<=', now()->addDays(30))
            ->count();

        $pendingInvoicesCount = ClientService::where('client_id', $client->id)
            ->where('paid', false)
            ->count();

        $recentServices = ClientService::where('client_id', $client->id)
            ->with('service')
            ->latest()
            ->take(5)
            ->get();

        $upcomingRenewals = $client->clientServices()
            ->with('service')
            ->whereDate('date_expiration', '<=', Carbon::now()->addDays(7))
            ->orderBy('date_expiration')
            ->get()
            ->map(function($service) {
                $service->status_label = now()->gt($service->date_expiration) ? 'Overdue' : 'Due Soon';
                return $service;
            });
        
        $pendingServicesCount = ClientService::where('client_id', $client->id)
            ->where('paid', false)
            ->count();

        return view('client.dashboard', [
            'activeServicesCount' => $activeServicesCount,
            'renewalsCount' => $renewalsCount,
            'pendingInvoicesCount' => $pendingInvoicesCount,
            'recentServices' => $recentServices,
            'upcomingRenewals' => $upcomingRenewals,
            'pendingServicesCount' => $pendingServicesCount,
        ]);
    }
}