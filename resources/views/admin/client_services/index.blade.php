<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Client Services
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('admin.client-services.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    + New Client Service
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start</th>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expire</th>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Latest Invoice</th>
                            <th scope="col" class="relative px-4 py-2"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($clientServices as $service)
                            @php
                                $latestInvoice = $service->invoices()->latest()->first();
                                $isExpired = now()->gt($service->date_expiration);
                                $invoiceStatus = $latestInvoice?->status ?? 'unpaid';
                            @endphp

                            <tr>
                                <!-- Client Name -->
                                <td class="px-4 py-2 whitespace-nowrap font-medium text-gray-800">
                                    {{ $service->client->name }}
                                </td>

                                <!-- Service Info -->
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">
                                        {{ $service->name }}
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        {{ $service->service->service }} 
                                        ({{ ucfirst($service->renew_type ?? $service->service->renew_type) }})
                                    </div>
                                </td>

                                <!-- Dates -->
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($service->date_renew)->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($service->date_expiration)->format('M d, Y') }}
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-2 whitespace-nowrap space-y-1">
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full
                                        {{ $isExpired ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $isExpired ? 'Expired' : 'Active' }}
                                    </span>
                                    <br>
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold rounded-full
                                        {{ $invoiceStatus === 'paid' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($invoiceStatus) }}
                                    </span>
                                </td>

                                <!-- Latest Invoice -->
                                <td class="px-4 py-2 whitespace-nowrap text-sm">
                                    @if($latestInvoice)
                                        <a href="{{ route('admin.invoices.show', $latestInvoice->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            #{{ $latestInvoice->id }} - ${{ number_format($latestInvoice->amount, 2) }}
                                        </a>
                                        <div class="text-xs mt-1 {{ $latestInvoice->status === 'paid' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ ucfirst($latestInvoice->status) }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">No invoice</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-4 py-2 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.client-services.edit', $service) }}"
                                       class="text-indigo-600 hover:text-indigo-900 mr-4 focus:outline-none focus:underline">
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="text-red-600 hover:text-red-900 focus:outline-none"
                                        onclick="confirmDelete({{ $service->id }})"
                                        aria-label="Delete Client Service #{{ $service->id }}">
                                        Delete
                                    </button>

                                    <form id="delete-form-{{ $service->id }}" action="{{ route('admin.client-services.destroy', $service) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-4 text-center text-gray-500">No client services found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $clientServices->links() }}
            </div>

        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Success message
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                timer: 2500,
                showConfirmButton: false,
            });
        @endif

        // Confirm delete using SweetAlert2
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>
