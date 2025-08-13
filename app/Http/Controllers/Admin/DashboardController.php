<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Service;
use App\Models\ClientService;
use App\Models\Activity;
use App\Models\SupportTicket;
use App\Models\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = auth()->user();

        // Core counts
        $clientsCount = Client::count();
        $servicesCount = Service::count();
        $clientServicesCount = ClientService::count();

        // Near Renewals (next 7 days)
        $nearRenewalsCount = ClientService::whereDate('date_expiration', '<=', now()->addDays(7))->count();

        // Unpaid services
        $unpaidServices = ClientService::whereHas('invoices', function($q) {
            $q->where('status', 'unpaid');
        })->with(['client', 'service', 'invoices'])->get();

        // Recent support tickets
        $recentTickets = SupportTicket::latest()->limit(5)->with('client')->get();

        // Upcoming renewals for SweetAlert
        $upcomingRenewals = ClientService::whereDate('date_expiration', '<=', now()->addDays(14))
            ->get()
            ->map(function ($service) {
                $service->status_label = $service->date_expiration->isPast() ? 'Overdue' : 'Due Soon';
                return $service;
            });

        // Unread payment notifications (simulate structure)
        $unreadNotifications = collect(auth()->user()->unreadNotifications ?? [])
            ->filter(fn($n) => isset($n->data['amount']));

        // Mark the payment notifications as read to prevent repeated alerts
        $unreadNotifications->each(function($notification) {
            $notification->markAsRead();
        });

        // PIE CHART: Hosting vs DomainName
        $hostingCount = Service::where('service', 'Hosting')->count();
        $domainCount = Service::where('service', 'DomainName')->count();

        // BAR CHART: Monthly client services
        $months = collect(range(1, 12))->map(fn($m) => Carbon::create()->month($m)->format('M'));

        $monthlyServiceCounts = collect(range(1, 12))->map(function ($month) {
            return \App\Models\ClientService::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $month)
                ->count();
        });

        return view('admin.dashboard', compact(
            'clientsCount',
            'servicesCount',
            'clientServicesCount',
            'nearRenewalsCount',
            'unpaidServices',
            'recentTickets',
            'upcomingRenewals',
            'unreadNotifications',
            'hostingCount',
            'domainCount',
            'months',
            'monthlyServiceCounts'
        ));
    }
}
