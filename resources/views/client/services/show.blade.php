<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Service Details: {{ $clientService->name }}
            </h2>
            <a href="{{ route('client.services.index') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                ← Back to Services
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Service Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Service Information</h3>

                            <div>
                                <p class="text-sm text-gray-500">Service Name</p>
                                <p class="mt-1 text-sm text-gray-900">{{ $clientService->name }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Service Type</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->service->service }}
                                    ({{ ucfirst($clientService->renew_type ?? $clientService->service->renew_type) }})
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Subtype</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->subtype ?? $clientService->service->subtype ?? 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Description</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->service->description ?? 'N/A' }}
                                </p>
                            </div>
                        </div>

                        <!-- Dates & Status -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-medium text-gray-900">Dates & Status</h3>

                            <div>
                                <p class="text-sm text-gray-500">Creation Date</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->date_creation 
                                        ? \Carbon\Carbon::parse($clientService->date_creation)->format('M d, Y') 
                                        : 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Last Renewal</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->date_renew 
                                        ? \Carbon\Carbon::parse($clientService->date_renew)->format('M d, Y') 
                                        : 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Expiration Date</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $clientService->date_expiration 
                                        ? \Carbon\Carbon::parse($clientService->date_expiration)->format('M d, Y') 
                                        : 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <p class="mt-1">
                                    @if($clientService->paid)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Payment Due
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Invoices Section -->
                    <div class="mt-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Related Invoices</h3>
                        
                        @if($clientService->invoices->count())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice #</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issued</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($clientService->invoices as $invoice)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $invoice->id }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($invoice->amount, 2) }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $invoice->issued_at->format('M d, Y') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $invoice->due_at->format('M d, Y') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                        {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ ucfirst($invoice->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <a href="{{ route('client.invoices.show', $invoice->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">No invoices found for this service.</p>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex space-x-4">
                        <a href="{{ route('client.services.renew', $clientService->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            Renew Service
                        </a>
                        
                        @if($clientService->latestInvoice)
                            <a href="{{ route('client.invoices.show', $clientService->latestInvoice->id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                                View Latest Invoice
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
