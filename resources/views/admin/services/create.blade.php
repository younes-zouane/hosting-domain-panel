<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create Service') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6">
        <form method="POST" action="{{ route('admin.services.store') }}">
            @include('admin.services._form', ['submitLabel' => 'Create'])
        </form>
    </div>
</x-app-layout>
