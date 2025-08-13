@props(['title'])

<div class="bg-gray-800 p-6 rounded-xl shadow-md">
    <h3 class="text-center text-xl font-semibold mb-4">{{ $title }}</h3>
    <div class="max-h-64 overflow-y-auto divide-y divide-gray-700">
        {{ $slot }}
    </div>
</div>
