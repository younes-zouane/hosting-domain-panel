<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Create Client Service
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 bg-white p-6 rounded shadow">
            <form action="{{ route('admin.client-services.store') }}" method="POST">
                @csrf
                @include('admin.client_services._form', ['submitLabel' => 'Create'])
            </form>
        </div>
    </div>
</x-app-layout>
