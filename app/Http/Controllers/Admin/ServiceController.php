<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderByDesc('created_at')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $hostingTypes = [
            'Shared Hosting' => ['Hostinger', 'Bluehost', 'SiteGround'],
            'VPS' => ['Contabo', 'OVH', 'DigitalOcean'],
            'Dedicated' => ['Hetzner', 'OVH', 'SoYouStart'],
        ];

        $domainTypes = [
            'gTLDs' => ['.com', '.net', '.org'],
            'newTLDs' => ['.app', '.tech', '.xyz'],
            'ccTLDs' => [],
        ];

        $service = new Service();

        return view('admin.services.create', compact('service', 'hostingTypes', 'domainTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service' => 'required|in:Hosting,DomainName',
            'type' => 'required|string|max:255',
            'subtype' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $data['mensual_price'] = round($data['price'] / 12 * 1.2, 2);
        $data['trimestre_price'] = round($data['price'] / 4 * 1.1, 2);

        Log::info('Storing service data:', $data);

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    }

    public function edit(Service $service)
    {
        $hostingTypes = [
            'Shared Hosting' => ['Hostinger', 'Bluehost', 'SiteGround'],
            'VPS' => ['Contabo', 'OVH', 'DigitalOcean'],
            'Dedicated' => ['Hetzner', 'OVH', 'SoYouStart'],
        ];

        $domainTypes = [
            'gTLDs' => ['.com', '.net', '.org'],
            'newTLDs' => ['.app', '.tech', '.xyz'],
            'ccTLDs' => [],
        ];

        return view('admin.services.edit', compact('service', 'hostingTypes', 'domainTypes'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'service' => 'required|in:Hosting,DomainName',
            'type' => 'required|string|max:255',
            'subtype' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $data['mensual_price'] = round($data['price'] / 12 * 1.2, 2);
        $data['trimestre_price'] = round($data['price'] / 4 * 1.1, 2);

        Log::info('Updating service id '.$service->id.' with data:', $data);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }
}
