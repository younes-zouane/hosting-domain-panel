<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Support
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-400 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Support Form --}}
            <div class="bg-white dark:bg-gray-900 p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Submit a New Ticket</h3>
                <form method="POST" action="{{ route('client.support.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Subject</label>
                        <input type="text" name="subject" 
                               class="mt-1 w-full border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm
                                      bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100
                                      focus:ring-indigo-500 focus:border-indigo-500" 
                               required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Message</label>
                        <textarea name="message" rows="4" 
                                  class="mt-1 w-full border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm
                                         bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100
                                         focus:ring-indigo-500 focus:border-indigo-500"
                                  required></textarea>
                    </div>
                    <button type="submit" 
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded transition">
                        Submit Ticket
                    </button>
                </form>
            </div>

            {{-- Ticket List --}}
            <div class="bg-white dark:bg-gray-900 p-6 shadow-sm rounded-lg">
                <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">My Tickets</h3>
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">ID</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Subject</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Status</th>
                            <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Created</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($tickets as $ticket)
                            <tr>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ $ticket->id }}</td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ $ticket->subject }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @if($ticket->status=='open') bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200
                                        @elseif($ticket->status=='pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-800 dark:text-yellow-200
                                        @else bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 @endif">
                                        {{ ucfirst($ticket->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ $ticket->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('client.support.show', $ticket->id) }}" 
                                       class="px-3 py-1 text-white bg-indigo-600 rounded hover:bg-indigo-700 text-xs transition">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-2 text-center text-gray-500 dark:text-gray-400">
                                    No support tickets yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $tickets->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
