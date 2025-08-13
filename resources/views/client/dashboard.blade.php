<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-blue-600 leading-tight 
                transition-all duration-300 dark:drop-shadow-md">
                {{ __('Client Dashboard') }}
            </h2>
            <div class="flex items-center space-x-4">
                <button id="theme-toggle" type="button" 
                    class="relative w-14 h-7 flex items-center bg-gray-300 dark:bg-gray-600 rounded-full p-1 transition-colors">
                    <div id="theme-toggle-circle" 
                        class="bg-white w-5 h-5 rounded-full shadow-md transform transition-transform duration-300 dark:translate-x-7">🌙
                    </div>
                </button>
                <span class="text-gray-500 dark:text-gray-400 text-sm hidden md:block">
                    <i class="fas fa-clock mr-1"></i> Last login: {{ auth()->user()->last_login_at?->diffForHumans() ?? 'First visit' }}
                </span>
            </div>
        </div>
    </x-slot>

    @if($upcomingRenewals->count())
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '⚠ Upcoming Service Renewals',
                html: `
                    <ul class="text-left list-none p-0 dark:text-gray-200">
                        @foreach($upcomingRenewals as $service)
                            <li class="mb-3">
                                <strong>{{ $service->name }}</strong> 
                                <span class="text-gray-600 dark:text-gray-300">({{ $service->service->service }})</span><br>
                                <small class="text-sm">
                                    Expires: <strong>{{ \Carbon\Carbon::parse($service->date_expiration)->format('M d, Y') }}</strong>
                                    @if($service->status_label == 'Overdue')
                                        <span class="text-red-500 font-bold"> — Overdue</span>
                                    @else
                                        <span class="text-yellow-500"> — Due Soon</span>
                                    @endif
                                </small>
                                @if(auth()->user()->isClient())
                                    <br>
                                    <a href="{{ route('client.services.renew', $service->id) }}" 
                                       class="inline-block mt-1 px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 transition-colors no-underline">
                                       Renew Now
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                `,
                icon: 'warning',
                confirmButtonText: 'Got it',
                width: 520,
                backdrop: true,
                customClass: {
                    confirmButton: 'bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg',
                    popup: 'dark:bg-gray-800 dark:text-white'
                }
            });
        });
    </script>
    @endif

    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
        {{-- Sidebar --}}
        <div class="w-20 hover:w-64 transition-all duration-300 bg-blue-600 dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 min-h-screen p-4 shadow-sm group">
            <div class="flex flex-col h-full">
                <div class="flex items-center space-x-2 mb-8 group-hover:justify-start justify-center">
                    <img src="{{ asset('images/blink.png') }}" alt="Logo" class="h-10 w-10 rounded-full">
                    <span class="font-bold text-xl hidden group-hover:block text-gray-800 dark:text-gray-200">Client Portal</span>
                </div>
                
                <nav class="flex-1 space-y-1">
                    <a href="{{ route('client.dashboard') }}" class="flex items-center space-x-2 p-3 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/30 text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20">
                        <i class="fas fa-tachometer-alt w-5 text-center text-blue-600 dark:text-blue-400"></i>
                        <span class="hidden group-hover:block font-medium">Dashboard</span>
                    </a>
                    <a href="{{ route('client.services.index') }}" class="flex items-center space-x-2 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <i class="fas fa-server w-5 text-center"></i>
                        <span class="hidden group-hover:block">My Services</span>
                    </a>
                    <a href="{{ route('client.invoices.index') }}" class="flex items-center space-x-2 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <i class="fas fa-file-invoice w-5 text-center"></i>
                        <span class="hidden group-hover:block">Invoices</span>
                    </a>
                    <a href="{{ route('client.support.index') }}" 
                       class="flex items-center space-x-2 p-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                        <i class="fas fa-headset w-5 text-center"></i>
                        <span class="hidden group-hover:block">Support</span>
                    </a>
                </nav>
                
                <div class="mt-auto pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center space-x-3 group-hover:justify-start justify-center">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" 
                             class="h-10 w-10 rounded-full border-2 border-gray-300 dark:border-gray-600">
                        <div class="hidden group-hover:block">
                            <div class="font-medium text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                            <a href="{{ route('profile.edit') }}" class="text-xs text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Manage Account</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <main class="flex-1 p-6 space-y-6">
            {{-- Welcome Card --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-800 dark:to-blue-900 p-6 rounded-xl shadow text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}</h2>
                        <p class="text-blue-100 dark:text-blue-200 mt-2">
                            You have <strong class="font-semibold">{{ $activeServicesCount ?? 0 }} active services</strong>, 
                            with <strong class="font-semibold">{{ $renewalsCount ?? 0 }} upcoming renewals</strong>.
                        </p>
                        <div class="mt-4 flex space-x-3">
                            <a href="{{ route('client.services.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-medium transition-colors">
                                View Services
                            </a>
                            <a href="{{ route('client.invoices.index') }}" class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-colors">
                                View Invoices
                            </a>
                        </div>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-calendar-check text-3xl"></i>
                    </div>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Services</p>
                            <h3 class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-1">{{ $activeServicesCount ?? 0 }}</h3>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full">
                            <i class="fas fa-check-circle text-blue-600 dark:text-blue-400"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('client.services.index') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium flex items-center">
                            View details <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Upcoming Renewals</p>
                            <h3 class="text-3xl font-bold text-green-600 dark:text-green-400 mt-1">{{ $renewalsCount ?? 0 }}</h3>
                        </div>
                        <div class="bg-green-100 dark:bg-green-900/30 p-3 rounded-full">
                            <i class="fas fa-clock text-green-600 dark:text-green-400"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('client.services.index', ['filter' => 'renewals']) }}" class="text-xs text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 font-medium flex items-center">
                            View renewals <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pending Invoices</p>
                            <h3 class="text-3xl font-bold text-purple-600 dark:text-purple-400 mt-1">{{ $pendingInvoicesCount ?? 0 }}</h3>
                        </div>
                        <div class="bg-purple-100 dark:bg-purple-900/30 p-3 rounded-full">
                            <i class="fas fa-receipt text-purple-600 dark:text-purple-400"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('client.invoices.index', ['status' => 'pending']) }}" class="text-xs text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 font-medium flex items-center">
                            View invoices <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Chart and Recent Activity Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Chart Section --}}
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow rounded-xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Service Status Overview</h3>
                        <div class="flex space-x-2">
                            <span class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <span class="w-3 h-3 rounded-full bg-green-500 mr-1"></span> Active
                            </span>
                            <span class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                                <span class="w-3 h-3 rounded-full bg-yellow-500 mr-1"></span> Pending
                            </span>
                        </div>
                    </div>
                    <div class="w-full h-64">
                        <canvas id="serviceStatusChart"></canvas>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('client.services.create') }}" class="flex items-center p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 text-blue-700 dark:text-blue-400 transition-colors">
                            <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-lg mr-3">
                                <i class="fas fa-plus text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <span class="font-medium">Add New Service</span>
                        </a>
                        <a href="{{ route('client.support.index') }}" class="flex items-center p-3 rounded-lg bg-green-50 dark:bg-green-900/20 hover:bg-green-100 dark:hover:bg-green-900/30 text-green-700 dark:text-green-400 transition-colors">
                            <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-lg mr-3">
                                <i class="fas fa-headset text-green-600 dark:text-green-400"></i>
                            </div>
                            <span class="font-medium">Open Support Ticket</span>
                        </a>
                        <a href="{{ route('client.invoices.index') }}" class="flex items-center p-3 rounded-lg bg-purple-50 dark:bg-purple-900/20 hover:bg-purple-100 dark:hover:bg-purple-900/30 text-purple-700 dark:text-purple-400 transition-colors">
                            <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-lg mr-3">
                                <i class="fas fa-file-invoice text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <span class="font-medium">Make a Payment</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 transition-colors">
                            <div class="bg-gray-100 dark:bg-gray-600 p-2 rounded-lg mr-3">
                                <i class="fas fa-user-cog text-gray-600 dark:text-gray-300"></i>
                            </div>
                            <span class="font-medium">Update Profile</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Recent Services --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-xl">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 flex items-center">
                            <div class="bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-400 p-2 rounded-lg mr-3">
                                <i class="fas fa-server"></i>
                            </div>
                            Recent Services
                        </h3>
                        <a href="{{ route('client.services.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium flex items-center">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($recentServices ?? [] as $service)
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 p-3 rounded-lg">
                                    <i class="fas fa-{{ $service->service->icon ?? 'cube' }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 dark:text-white">{{ $service->name }}</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $service->service->service ?? 'N/A' }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-6">
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Status</p>
                                    @if($service->paid)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">Active</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Payment Due</span>
                                    @endif
                                </div>
                                
                                <div class="text-center">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Renewal</p>
                                    <p class="text-sm font-medium dark:text-gray-300">
                                        @isset($service->date_expiration)
                                            {{ $service->date_expiration->format('M d, Y') }}
                                        @else
                                            N/A
                                        @endisset
                                    </p>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <a href="{{ route('client.services.show', $service->id) }}" 
                                       class="px-3 py-1 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-md transition-colors">
                                        <i class="fas fa-eye mr-1"></i> View
                                    </a>
                                    <a href="{{ route('client.services.renew', $service->id) }}" 
                                       class="px-3 py-1 text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-md transition-colors">
                                        <i class="fas fa-sync-alt mr-1"></i> Renew
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                        <p class="text-gray-500 dark:text-gray-400">No services found</p>
                        <a href="{{ route('client.services.create') }}" class="text-blue-600 dark:text-blue-400 hover:underline mt-2 inline-block">
                            Add your first service
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>

    <!-- Add Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('serviceStatusChart').getContext('2d');
            const getChartColors = () => {
                if (document.documentElement.classList.contains('dark')) {
                    return {
                        background: ['#22c55e', '#facc15'], // Softer dark mode greens/yellows
                        border: ['#1f2937', '#1f2937'] // Matches dark background
                    };
                }
                return {
                    background: ['#16a34a', '#eab308'],
                    border: ['#ffffff', '#ffffff']
                };
            };

            const colors = getChartColors();
            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Active Services', 'Pending Payment'],
                    datasets: [{
                        data: [{{ $activeServicesCount }}, {{ $pendingServicesCount }}],
                        backgroundColor: ['#16a34a', '#eab308'],
                        borderColor: ['#ffffff', '#ffffff'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            bodyFont: {
                                size: 14,
                                family: "'Inter', sans-serif"
                            },
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '75%',
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });

            // Auto-update colors when theme changes
            const observer = new MutationObserver(() => {
                const newColors = getChartColors();
                chart.data.datasets[0].backgroundColor = newColors.background;
                chart.data.datasets[0].borderColor = newColors.border;
                chart.update();
            });
            observer.observe(document.documentElement, {
                attributes: true
            });
        });

        // Dark mode toggle script
        document.addEventListener('DOMContentLoaded', function() {
        const userPrefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const localStorageTheme = localStorage.getItem('color-theme');
        
        if (localStorageTheme === 'dark' || (!localStorageTheme && userPrefersDark)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        document.getElementById('theme-toggle').addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
        });
    });
    </script>
</x-app-layout>