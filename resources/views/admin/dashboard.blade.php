<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-400 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-900 text-white">
        {{-- Sidebar --}}
        <aside class="w-20 hover:w-64 transition-all duration-300 bg-gray-900 min-h-screen p-4 rounded-lg shadow-md group">
            <ul class="space-y-4 mt-6">
                <li><a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 hover:text-blue-400"><span>🧩</span><span class="hidden group-hover:inline">Dashboard</span></a></li>
                <li><a href="{{ route('admin.clients.index') }}" class="flex items-center space-x-2 hover:text-blue-400"><span>👤</span><span class="hidden group-hover:inline">Manage Clients</span></a></li>
                <li><a href="{{ route('admin.services.index') }}" class="flex items-center space-x-2 hover:text-blue-400"><span>🛠️</span><span class="hidden group-hover:inline">Manage Services</span></a></li>
                <li><a href="{{ route('admin.client-services.index') }}" class="flex items-center space-x-2 hover:text-blue-400"><span>📋</span><span class="hidden group-hover:inline">Client Services</span></a></li>
            </ul>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-8 space-y-8">

            {{-- Welcome --}}
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 p-6 rounded-xl shadow-md">
                <h2 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}</h2>
                <p class="text-sm text-gray-200">You are logged in as <strong>Admin</strong>.</p>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <x-stat-card title="Total Clients" value="{{ $clientsCount }}" color="from-blue-500 to-blue-700" />
                <x-stat-card title="Total Services" value="{{ $servicesCount }}" color="from-green-500 to-green-700" />
                <x-stat-card title="Client Services" value="{{ $clientServicesCount }}" color="from-purple-500 to-purple-700" />
                <x-stat-card title="Near Renewals" value="{{ $nearRenewalsCount }}" color="from-yellow-500 to-yellow-700" />
            </div>

            {{-- Charts Section --}}
            <div class="bg-gray-800 p-6 rounded-xl shadow-md">
                <h3 class="text-center text-lg font-bold mb-4 text-white">📊 Service Analytics</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Pie Chart --}}
                    <div class="bg-gray-900 p-4 rounded-lg shadow">
                        <h4 class="text-sm text-gray-300 mb-2">Service Type Distribution</h4>
                        <div class="relative h-64">
                            <canvas id="servicesPieChart"></canvas>
                        </div>
                    </div>

                    {{-- Bar Chart --}}
                    <div class="bg-gray-900 p-4 rounded-lg shadow">
                        <h4 class="text-sm text-gray-300 mb-2">Monthly Client Services</h4>
                        <div class="relative h-64">
                            <canvas id="monthlyBarChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Unpaid Services --}}
            <x-dashboard-box title="🧾 Recent Unpaid Services">
                @forelse ($unpaidServices as $service)
                    @php $latestInvoice = $service->invoices->first(); @endphp
                    <div class="py-2 text-sm text-gray-200 flex justify-between items-center">
                        <div>
                            <a href="{{ route('admin.client-services.show', $service->id) }}" class="hover:underline text-blue-400">
                                {{ $service->client->name }} — <strong>{{ $service->service->service }}</strong>
                            </a>
                            <span class="text-red-400 text-xs block">
                                Expires {{ $service->date_expiration->format('Y-m-d') }}
                            </span>
                        </div>
                        @if($latestInvoice)
                            <span class="px-2 py-1 bg-red-600 text-white text-xs rounded">
                                Invoice #{{ $latestInvoice->id }} — {{ ucfirst($latestInvoice->status) }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-400 py-2">No unpaid services found.</p>
                @endforelse
            </x-dashboard-box>

            {{-- Support Tickets --}}
            <x-dashboard-box title="🎫 Recent Support Tickets">
                @forelse($recentTickets as $ticket)
                    <div class="border-b border-gray-700 py-2 text-sm text-gray-200 flex justify-between items-center">
                        <div>
                            <strong>{{ $ticket->client->name ?? 'Unknown Client' }}</strong> — {{ $ticket->subject }}
                            <span class="text-xs {{ $ticket->status == 'open' ? 'text-green-400' : 'text-gray-400' }}">
                                ({{ ucfirst($ticket->status) }})
                            </span>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.support.show', $ticket->id) }}" class="text-blue-400 hover:underline">View</a>
                            <button type="button" class="text-red-400 hover:underline" onclick="confirmDelete({{ $ticket->id }})">Delete</button>
                            <form id="delete-form-{{ $ticket->id }}" action="{{ route('admin.support.destroy', $ticket->id) }}" method="POST" class="hidden">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">No support tickets yet.</p>
                @endforelse
            </x-dashboard-box>

        </main>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Delete confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This ticket will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then(result => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        // Alerts for support, renewals, and payments
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('support_alert'))
                Swal.fire({
                    title: '📩 New Support Tickets',
                    text: '{{ session('support_alert') }}',
                    icon: 'info',
                    confirmButtonText: 'View Tickets',
                    showCancelButton: true,
                    cancelButtonText: 'Later',
                    backdrop: true
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('admin.support.index') }}";
                    }
                });
            @endif

            @if($upcomingRenewals->count())
                Swal.fire({
                    title: '⚠ Upcoming Service Renewals',
                    html: `<ul class="text-left list-none p-0">
                        @foreach($upcomingRenewals as $service)
                            <li class="mb-2">
                                <strong>{{ $service->name }}</strong> ({{ $service->service->service }})<br>
                                <small>
                                    Expires: <strong>{{ \Carbon\Carbon::parse($service->date_expiration)->format('M d, Y') }}</strong>
                                    @if($service->status_label == 'Overdue')
                                        <span class="text-red-500 font-bold"> — Overdue</span>
                                    @else
                                        <span class="text-orange-400"> — Due Soon</span>
                                    @endif
                                </small>
                            </li>
                        @endforeach
                    </ul>`,
                    icon: 'warning',
                    confirmButtonText: 'Okay',
                    width: 520,
                    backdrop: true
                });
            @endif

            @if($unreadNotifications->count() > 0)
                Swal.fire({
                    title: '💰 Payment Received',
                    html: `<ul class="text-left list-none p-0">
                        @foreach($unreadNotifications as $notification)
                            <li>
                                <strong>{{ $notification->data['client_name'] }}</strong> paid
                                {{ $notification->data['service_name'] }}
                                (${{ number_format($notification->data['amount'], 2) }})
                            </li>
                        @endforeach
                    </ul>`,
                    icon: 'success',
                    confirmButtonText: 'OK',
                    width: 480
                });
            @endif
        });
    </script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let pieChart, barChart;
        // Pie Chart: Hosting vs DomainName
        const pieCtx = document.getElementById('servicesPieChart').getContext('2d');
        if (pieChart) pieChart.destroy();
        pieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Hosting', 'DomainName'],
                datasets: [{
                    label: 'Services',
                    data: [{{ $hostingCount ?? 0 }}, {{ $domainCount ?? 0 }}],
                    backgroundColor: ['#4f46e5', '#10b981'],
                    hoverOffset: 10,
                    borderWidth: 2,
                    borderColor: '#1f2937'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: '#e5e7eb' },
                        position: 'bottom'
                    }
                }
            }
        });

        // Bar Chart: Monthly client services
        const barCtx = document.getElementById('monthlyBarChart').getContext('2d');
        if (barChart) barChart.destroy();
        barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months ?? []) !!},
                datasets: [{
                    label: 'New Services',
                    data: {!! json_encode($monthlyServiceCounts ?? []) !!},
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: { color: '#d1d5db' },
                        grid: { color: '#374151' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#d1d5db' },
                        grid: { color: '#374151' }
                    }
                },
                plugins: {
                    legend: {
                        labels: { color: '#e5e7eb' }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/jspdf"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas"></script>

</x-app-layout>
