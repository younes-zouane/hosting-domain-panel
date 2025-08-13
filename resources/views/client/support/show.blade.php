<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ticket #{{ $ticket->id }} — {{ $ticket->subject }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Original message --}}
            <div class="bg-white p-6 rounded shadow space-y-2">
                <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
                <p><strong>Created:</strong> {{ $ticket->created_at->format('M d, Y H:i') }}</p>
                <div class="p-4 bg-gray-50 rounded border text-sm">
                    {{ $ticket->message }}
                </div>
            </div>

            {{-- Replies --}}
            <div class="bg-white p-6 rounded shadow space-y-4">
                <h3 class="font-semibold">Replies</h3>
                @forelse($ticket->replies as $reply)
                    <div class="p-3 rounded border 
                                {{ $reply->user->isAdmin() ? 'bg-indigo-50' : 'bg-gray-50' }}">
                        <p class="text-sm">{{ $reply->message }}</p>
                        <p class="text-xs text-gray-500 mt-1">
                            By {{ $reply->user->name }} — {{ $reply->created_at->diffForHumans() }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No replies yet.</p>
                @endforelse
            </div>

            {{-- Reply Form --}}
            @if($ticket->status != 'closed')
            <div class="bg-white p-6 rounded shadow">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('client.support.reply', $ticket) }}" method="POST" class="space-y-4">
                    @csrf
                    <textarea name="message" rows="4" required
                        class="w-full border-gray-300 rounded shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Type your reply..."></textarea>
                    <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Send Reply
                    </button>
                    <button id="closeTicketBtn" type="button"
                            class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700">Close Ticket</button>
                    </div>
                </form>

                <form id="closeTicketForm" action="{{ route('admin.support.close', $ticket) }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('closeTicketBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will close the ticket and no more replies can be added.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, close it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('closeTicketForm').submit();
                }
            });
        });
    </script>
    @endpush

</x-app-layout>
