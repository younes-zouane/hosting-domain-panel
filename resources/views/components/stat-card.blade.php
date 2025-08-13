@props(['title', 'value', 'color' => 'from-blue-500 to-blue-700'])

<div class="bg-gradient-to-br {{ $color }} p-5 rounded-lg shadow-lg text-center">
    <h3 class="text-sm uppercase tracking-wide">{{ $title }}</h3>
    <p class="text-3xl font-bold">{{ $value }}</p>
</div>
