<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-blue-600 leading-tight">
                My Services
            </h2>
            <a href="{{ route('client.services.create') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                + Add Service
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Service</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Renew Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Renewal Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Expiration Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($clientServices as $service)
                                @php
                                    $latestInvoice = $service->latestInvoice;
                                    $dueSoon = $latestInvoice && $latestInvoice->status === 'unpaid' && now()->lt($latestInvoice->due_at);
                                    $overdue = $latestInvoice && $latestInvoice->status === 'unpaid' && now()->gt($latestInvoice->due_at);

                                    $expiration = \Carbon\Carbon::parse($service->date_expiration);
                                    $daysLeft = now()->diffInDays($expiration, false);

                                    $expirationColor = match(true) {
                                        $daysLeft <= 7 => 'bg-red-100 text-red-800',
                                        $daysLeft <= 30 => 'bg-yellow-100 text-yellow-800',
                                        default => 'bg-green-100 text-green-800',
                                    };

                                    $cycle = $service->renew_type ?? $service->service->renew_type;
                                    $cycleLabel = match($cycle) {
                                        'annual' => '🕒 Annual',
                                        'mensual' => '📅 Monthly',
                                        'trimestre' => '🗓️ Quarterly',
                                        default => '❓ Unknown'
                                    };
                                @endphp

                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    {{-- Service Name & Info --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        <div class="font-medium text-blue-600">
                                            <a href="{{ route('client.services.show', $service->id) }}" class="hover:underline">
                                                {{ $service->name }}
                                            </a>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $service->service->service }} 
                                            @if($service->service->type) - {{ $service->service->type }} @endif
                                        </div>
                                        @if($latestInvoice)
                                            <div class="text-xs mt-1">
                                                <a href="{{ route('client.invoices.show', $latestInvoice->id) }}" 
                                                   class="text-indigo-500 hover:underline">
                                                    View Invoice #{{ $latestInvoice->id }}
                                                </a>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Renew Type --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        {{ $cycleLabel }}
                                    </td>

                                    {{-- Renewal Date --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        {{ \Carbon\Carbon::parse($service->date_renew)->format('M d, Y') }}
                                    </td>

                                    {{-- Expiration Date with Badge --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $expirationColor }}">
                                            {{ $expiration->format('M d, Y') }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        @if($latestInvoice)
                                            @if($latestInvoice->status === 'paid')
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Paid
                                                </span>
                                            @elseif($overdue)
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Overdue
                                                </span>
                                            @elseif($dueSoon)
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Payment Due
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    Unpaid
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                                No Invoice
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        <a href="{{ route('client.services.renew', $service->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            Renew
                                        </a>
                                        <a href="{{ route('client.services.show', $service->id) }}" 
                                           class="text-gray-600 hover:text-gray-900">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-gray-100">
                                        You don't have any services yet. 
                                        <a href="{{ route('client.services.create') }}" class="text-indigo-600 hover:underline">
                                            Add your first service
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $clientServices->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
