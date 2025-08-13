<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-white leading-tight">
            Services
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- SweetAlert2 success message --}}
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

            {{-- New Service Button --}}
            <div class="mb-4">
                <a href="{{ route('admin.services.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    + New Service
                </a>
            </div>

            {{-- Services Table --}}
            <div class="backdrop-blur-md bg-white/70 dark:bg-gray-900/50 shadow-xl sm:rounded-lg overflow-x-auto border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 dark:bg-gray-800/70">
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Service</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Type</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Subtype</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Annual ($)</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Mensual ($)</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Trimestre ($)</th>
                            <th class="px-4 py-2 text-right text-gray-700 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($services as $service)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60 transition">
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">{{ $service->service }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">{{ $service->type }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">{{ $service->subtype ?: '-' }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">${{ number_format($service->price, 2) }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">${{ number_format($service->mensual_price ?? 0, 2) }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-200">${{ number_format($service->trimestre_price ?? 0, 2) }}</td>
                                <td class="px-4 py-2 text-right">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="text-indigo-500 hover:text-indigo-700 dark:hover:text-indigo-400 mr-3">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline-block" onsubmit="return confirmDelete(this);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 dark:hover:text-red-400">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">No services found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $services->links() }}
            </div>
        </div>
    </div>

    {{-- SweetAlert2 Delete Confirmation --}}
    <script>
        function confirmDelete(form) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This service will be deleted!",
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
            return false;
        }
    </script>
</x-app-layout>
