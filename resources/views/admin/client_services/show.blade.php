<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                Client Service Details
            </h2>
            <a href="{{ route('admin.client-services.index') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                ← Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">

                <!-- Client & Service Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Client Information</h3>
                        <p><strong>Name:</strong> {{ $clientService->client->name }}</p>
                        <p><strong>Email:</strong> {{ $clientService->client->email }}</p>
                        <p><strong>Address:</strong> {{ $clientService->client->address }}</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Service Information</h3>
                        <p><strong>Service:</strong> {{ $clientService->service->service }}</p>
                        <p><strong>Type:</strong> {{ $clientService->service->type ?? 'N/A' }}</p>
                        <p><strong>Subtype:</strong> {{ $clientService->service->subtype ?? 'N/A' }}</p>
                        <p>
                            <strong>Renew Type:</strong> 
                            @switch($clientService->renew_type ?? $clientService->service->renew_type)
                                @case('annual') <span class="text-green-600">Annual</span> @break
                                @case('mensual') <span class="text-blue-600">Mensual</span> @break
                                @case('trimestre') <span class="text-yellow-600">Trimestral</span> @break
                                @default <span class="text-gray-500">Unknown</span>
                            @endswitch
                        </p>
                        <p><strong>Annual Price:</strong> ${{ number_format($clientService->service->price, 2) }}</p>
                        <p>
                            <strong>Invoice Amount ({{ ucfirst($clientService->renew_type) }}):</strong>
                            ${{ number_format($clientService->latestInvoice->amount ?? 0, 2) }}
                        </p>
                    </div>
                </div>

                <!-- Dates & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Dates & Status</h3>
                        <p><strong>Creation Date:</strong> {{ optional($clientService->date_creation)->format('M d, Y') ?? 'N/A' }}</p>
                        <p><strong>Last Renewal:</strong> {{ optional($clientService->date_renew)->format('M d, Y') ?? 'N/A' }}</p>
                        <p><strong>Expiration Date:</strong> {{ optional($clientService->date_expiration)->format('M d, Y') ?? 'N/A' }}</p>
                        <p>
                            <strong>Status:</strong>
                            @php $latestInvoice = $clientService->latestInvoice; @endphp
                            @if($latestInvoice && $latestInvoice->status === 'paid')
                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Paid
                                </span>
                            @elseif($latestInvoice)
                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Unpaid
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    No Invoice
                                </span>
                            @endif
                        </p>
                    </div>

                    <!-- Audit Info -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Audit</h3>
                        <p><strong>Action:</strong> {{ $clientService->action }}</p>
                        <p><strong>Created At:</strong> {{ $clientService->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Updated At:</strong> {{ $clientService->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>

                <!-- Related Invoices -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Related Invoices</h3>
                    @if($clientService->invoices->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Issued</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Due</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($clientService->invoices as $invoice)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $invoice->id }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">${{ number_format($invoice->amount, 2) }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $invoice->issued_at->format('M d, Y') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $invoice->due_at->format('M d, Y') }}</td>
                                        <td class="px-4 py-2 text-sm">
                                            <span class="px-2 inline-flex text-xs font-semibold rounded-full 
                                                {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($invoice->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No invoices found for this service.</p>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-2 pt-4">
                    <a href="{{ route('admin.client-services.edit', $clientService) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        ✏️ Edit
                    </a>
                    <form method="POST" action="{{ route('admin.client-services.destroy', $clientService) }}" class="inline delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            🗑️ Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Success alert
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
        @endif

        // Delete confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will permanently delete the client service!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
