<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Ticket #{{ $ticket->id }} — {{ $ticket->subject }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Ticket Info --}}
            <div class="bg-white p-6 rounded-lg shadow-sm space-y-2">
                <p><strong>Client:</strong> {{ $ticket->client->name }}</p>
                <p><strong>Email:</strong> {{ $ticket->client->email }}</p>
                <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
                <p><strong>Created At:</strong> {{ $ticket->created_at->format('M d, Y H:i') }}</p>
                <p class="mt-4"><strong>Message:</strong></p>
                <div class="p-4 bg-gray-50 rounded border text-sm">{{ $ticket->message }}</div>
            </div>

            {{-- Replies --}}
            <div class="bg-white p-6 rounded-lg shadow-sm space-y-4">
                <h3 class="font-semibold">Replies</h3>
                @forelse($ticket->replies as $reply)
                    <div class="p-3 rounded border {{ $reply->user->isAdmin() ? 'bg-indigo-50' : 'bg-gray-50' }}">
                        <p class="text-sm text-gray-700">{{ $reply->message }}</p>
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
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('admin.support.reply', $ticket) }}" method="POST" class="space-y-4">
                    @csrf
                    <textarea name="message" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500" placeholder="Type your reply..." required></textarea>
                    <div class="flex space-x-2">
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Send Reply</button>
                        <form action="{{ route('admin.support.close', $ticket) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700">Close Ticket</button>
                        </form>
                    </div>
                </form>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
