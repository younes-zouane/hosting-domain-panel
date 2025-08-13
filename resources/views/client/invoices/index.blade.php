<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-blue-600 dark:text-blue-400 leading-tight">
                My Invoices
            </h2>
            <a href="{{ route('client.dashboard') }}" 
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                ← Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
                    
                    @if($invoices->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Service</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Issued At</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Due At</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($invoices as $invoice)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <!-- Service Info -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                <a href="{{ route('client.services.show', $invoice->clientService->id) }}" 
                                                   class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-600 font-medium">
                                                    {{ $invoice->clientService->name }}
                                                </a>
                                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ $invoice->clientService->service->service }} 
                                                    ({{ ucfirst($invoice->clientService->service->renew_type) }})
                                                </div>
                                            </td>

                                            <!-- Amount -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                ${{ number_format($invoice->amount, 2) }}
                                            </td>

                                            <!-- Issued Date -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                {{ $invoice->issued_at->format('M d, Y') }}
                                            </td>

                                            <!-- Due Date with Overdue Highlight -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                {{ $invoice->due_at->format('M d, Y') }}
                                                @if($invoice->status === 'unpaid')
                                                    @if(now()->gt($invoice->due_at))
                                                        <span class="ml-2 text-xs text-red-600 dark:text-red-400 font-semibold">Overdue</span>
                                                    @else
                                                        <span class="ml-2 text-xs text-yellow-600 dark:text-yellow-400">Due Soon</span>
                                                    @endif
                                                @endif
                                            </td>

                                            <!-- Status Badge -->
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @switch($invoice->status)
                                                        @case('paid') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-200 @break
                                                        @case('unpaid') bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-200 @break
                                                        @case('pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-200 @break
                                                        @default bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                                    @endswitch
                                                ">
                                                    {{ ucfirst($invoice->status) }}
                                                </span>
                                            </td>

                                            <!-- Actions -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-right">
                                                <a href="{{ route('client.invoices.show', $invoice->id) }}" 
                                                   class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-600 mr-3 transition">
                                                    View
                                                </a>
                                                @if($invoice->status === 'unpaid')
                                                    <a href="{{ route('client.invoices.show', $invoice->id) }}" 
                                                       class="text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-600 font-semibold transition">
                                                        Pay Now
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $invoices->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 dark:text-gray-400">No invoices found.</p>
                            <a href="{{ route('client.services.index') }}" 
                               class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                                Browse Services
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
