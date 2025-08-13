<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Clients') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- SweetAlert success --}}
            @if(session('success'))
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: '{{ session('success') }}',
                            timer: 2500,
                            showConfirmButton: false
                        });
                    });
                </script>
            @endif

            {{-- New Client Button --}}
            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.clients.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition duration-200">
                    <span class="text-lg font-semibold">+</span> {{ __('New Client') }}
                </a>
            </div>

            {{-- Dark Table --}}
            <div class="bg-gray-900 shadow-md rounded-lg overflow-x-auto border border-gray-700">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Activity</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Address</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-900 divide-y divide-gray-800">
                        @forelse ($clients as $client)
                            <tr class="hover:bg-gray-800 transition duration-150">
                                <td class="px-4 py-3 text-gray-200">{{ $client->name }}</td>
                                <td class="px-4 py-3 text-gray-200">{{ $client->email }}</td>
                                <td class="px-4 py-3 text-gray-200">{{ $client->category->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-200">{{ $client->activity->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-gray-200">{{ $client->address }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.clients.edit', $client) }}"
                                       class="text-indigo-400 hover:text-indigo-300 mr-4 font-medium">Edit</a>

                                    {{-- Delete with SweetAlert2 --}}
                                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="inline-block delete-client-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="text-red-400 hover:text-red-300 font-medium delete-client-btn">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4 text-center text-gray-400" colspan="6">
                                    {{ __('No clients found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $clients->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    {{-- SweetAlert2 Delete Confirmation --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-client-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('form');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This client and related data will be deleted!",
                        icon: 'warning',
                        background: '#1f2937',
                        color: '#fff',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#374151',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>
