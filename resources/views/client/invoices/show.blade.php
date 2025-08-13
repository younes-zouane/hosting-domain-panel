<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-blue-600 leading-tight dark:text-blue-400">
                Invoice #{{ $invoice->id }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('client.services.show', $invoice->clientService->id) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    ← Back to Service
                </a>
                <a href="{{ route('client.invoices.index') }}" 
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                    All Invoices
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6 space-y-8">

                    <!-- Invoice & Service Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <!-- Left: Invoice Details -->
                        <div class="space-y-5">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-700 pb-2">
                                Invoice Details
                            </h3>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Service</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    <a href="{{ route('client.services.show', $invoice->clientService->id) }}" 
                                       class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-600 font-medium">
                                        {{ $invoice->clientService->name }}
                                    </a>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">
                                        {{ $invoice->clientService->service->service }} 
                                        ({{ ucfirst($invoice->clientService->renew_type ?? $invoice->clientService->service->renew_type) }})
                                    </span>
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Client</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-medium">
                                    {{ $invoice->clientService->client->name }}
                                </p>
                                @if($invoice->clientService->client->email)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $invoice->clientService->client->email }}</p>
                                @endif
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Amount</p>
                                <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    ${{ number_format($invoice->amount, 2) }}
                                </p>
                            </div>
                        </div>

                        <!-- Right: Timeline & Status -->
                        <div class="space-y-5">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-700 pb-2">
                                Timeline
                            </h3>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Issued At</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $invoice->issued_at->format('M d, Y') }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Due At</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                                    {{ $invoice->due_at->format('M d, Y') }}
                                    @if($invoice->status === 'unpaid')
                                        @if(now()->gt($invoice->due_at))
                                            <span class="ml-2 text-xs text-red-600 dark:text-red-400 font-semibold">Overdue</span>
                                        @else
                                            <span class="ml-2 text-xs text-yellow-600 dark:text-yellow-400 font-medium">Due Soon</span>
                                        @endif
                                    @endif
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                                <p class="mt-1">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @switch($invoice->status)
                                            @case('paid') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100 @break
                                            @case('unpaid') bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100 @break
                                            @case('pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100 @break
                                            @default bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                        @endswitch">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Button -->
                    @if($invoice->status === 'unpaid')
                        <div class="pt-6 border-t border-gray-300 dark:border-gray-700">
                            <form id="pay-form" action="{{ route('client.invoices.pay', $invoice->id) }}" method="POST">
                                @csrf
                                <label for="pay_amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Enter Amount to Pay <span class="text-red-500">*</span>
                                </label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="pay_amount"
                                    name="pay_amount"
                                    placeholder="{{ number_format($invoice->amount, 2) }}"
                                    class="mb-4 block w-1/3 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm
                                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                                           focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                    required
                                >
                                <button
                                    type="button"
                                    id="pay-btn"
                                    class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-md transition font-semibold"
                                >
                                    💳 Pay Now
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const payBtn = document.getElementById('pay-btn');
            const payAmountInput = document.getElementById('pay_amount');
            const invoiceAmount = {{ $invoice->amount }};

            if (payBtn) {
                payBtn.addEventListener('click', function () {
                    const enteredAmount = parseFloat(payAmountInput.value);

                    if (isNaN(enteredAmount) || enteredAmount <= 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Invalid Amount',
                            text: 'Please enter a valid payment amount greater than zero.'
                        });
                        return;
                    }

                    if (enteredAmount < invoiceAmount) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Insufficient Amount',
                            text: `The amount entered is less than the invoice total of $${invoiceAmount.toFixed(2)}. Please enter the full amount.`
                        });
                        return;
                    }

                    Swal.fire({
                        title: 'Confirm Payment',
                        text: `Are you sure you want to pay $${enteredAmount.toFixed(2)} for this invoice?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#16a34a',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Pay Now'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('pay-form').submit();
                        }
                    });
                });
            }
        });
    </script>
</x-app-layout>
