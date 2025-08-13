@csrf

@php
    $selectedClient = old('client_id', $clientService->client_id ?? '');
    $selectedService = old('service_id', $clientService->service_id ?? '');
    $selectedAction = old('action', $clientService->action ?? 'Renewed');
    $renewTypes = ['annual' => 'Annual', 'mensual' => 'Mensual', 'trimestre' => 'Trimestre'];
    $selectedRenewType = old('renew_type', $clientService->renew_type ?? '');
@endphp

<div class="space-y-6 max-w-xl mx-auto">

    {{-- Client --}}
    <div>
        <label for="client_id" class="block text-sm font-semibold text-gray-700 mb-1">Client</label>
        <select id="client_id" name="client_id"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
            <option value="" disabled {{ $selectedClient ? '' : 'selected' }}>-- Select Client --</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" @selected($client->id == $selectedClient)>
                    {{ $client->name }}
                </option>
            @endforeach
        </select>
        @error('client_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Service --}}
    <div>
        <label for="service_id" class="block text-sm font-semibold text-gray-700 mb-1">Service (Service - Type - Subtype)</label>
        <select id="service_id" name="service_id"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
            <option value="" disabled {{ $selectedService ? '' : 'selected' }}>-- Select Service --</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected($service->id == $selectedService)>
                    {{ $service->service }} - {{ $service->type }}@if($service->subtype) - {{ $service->subtype }}@endif
                </option>
            @endforeach
        </select>
        @error('service_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Renew Type --}}
    <div>
        <label for="renew_type" class="block text-sm font-semibold text-gray-700 mb-1">Renew Type</label>
        <select id="renew_type" name="renew_type"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
            <option value="" disabled {{ $selectedRenewType ? '' : 'selected' }}>-- Select Renew Type --</option>
            @foreach ($renewTypes as $key => $label)
                <option value="{{ $key }}" @selected($key == $selectedRenewType)>{{ $label }}</option>
            @endforeach
        </select>
        @error('renew_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700">Price ($)</label>
        <input 
            type="text" 
            id="service_price" 
            class="mt-1 block w-full border-gray-300 rounded-md bg-gray-100 cursor-not-allowed" 
            readonly 
            value=""
            placeholder="Price will appear here" />
    </div>

    {{-- Name --}}
    <div>
        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Name (Domain/Hosting)</label>
        <input id="name" name="name" type="text"
            value="{{ old('name', $clientService->name ?? '') }}"
            placeholder="e.g. example.com or My VPS"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Creation Date --}}
    <div>
        <label for="date_creation" class="block text-sm font-semibold text-gray-700 mb-1">Creation Date</label>
        <input id="date_creation" name="date_creation" type="date"
            value="{{ old('date_creation', $clientService->date_creation ?? now()->format('Y-m-d')) }}"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
        @error('date_creation')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Renew Date --}}
    <div>
        <label for="date_renew" class="block text-sm font-semibold text-gray-700 mb-1">Renew Date</label>
        <input id="date_renew" name="date_renew" type="date"
            value="{{ old('date_renew', $clientService->date_renew ?? now()->format('Y-m-d')) }}"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
        @error('date_renew')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Expiration Date (readonly) --}}
    <div>
        <label for="date_expiration" class="block text-sm font-semibold text-gray-700 mb-1">Expiration Date</label>
        <input id="date_expiration" name="date_expiration" type="date"
            value="{{ old('date_expiration', $clientService->date_expiration ?? '') }}"
            readonly
            class="w-full rounded-md border border-gray-300 px-3 py-2 bg-gray-100 cursor-not-allowed shadow-sm">
        @error('date_expiration')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Paid Checkbox --}}
    <div class="flex items-center space-x-2">
        <input type="checkbox" id="paid" name="paid" value="1" @checked(old('paid', $clientService->paid ?? false))
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
        <label for="paid" class="text-sm font-semibold text-gray-700 select-none">Paid?</label>
    </div>

    {{-- Action --}}
    <div>
        <label for="action" class="block text-sm font-semibold text-gray-700 mb-1">Action</label>
        <select id="action" name="action"
            class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
            required>
            <option value="Renewed" @selected($selectedAction === 'Renewed')>Renewed</option>
            <option value="Cancelled" @selected($selectedAction === 'Cancelled')>Cancelled</option>
        </select>
        @error('action')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Submit Buttons --}}
    <div class="pt-6 flex justify-end space-x-3">
        <a href="{{ route('admin.client-services.index') }}"
            class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            Cancel
        </a>
        <button type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            {{ $submitLabel }}
        </button>
    </div>
</div>

<script>
    const services = @json($services);

    const serviceSelect = document.getElementById('service_id');
    const renewTypeSelect = document.getElementById('renew_type');
    const renewDateInput = document.getElementById('date_renew');
    const expirationInput = document.getElementById('date_expiration');
    const priceInput = document.getElementById('service_price');

    function calculateExpiration(dateRenew, renewType) {
        if (!dateRenew || !renewType) return '';

        const date = new Date(dateRenew);
        if (isNaN(date)) return '';

        switch (renewType.toLowerCase()) {
            case 'mensual':
                date.setMonth(date.getMonth() + 1);
                break;
            case 'trimestre':
                date.setMonth(date.getMonth() + 3);
                break;
            case 'annual':
            case 'annual':
                date.setFullYear(date.getFullYear() + 1);
                break;
            case 'annual':
            default:
                date.setFullYear(date.getFullYear() + 1);
                break;
        }
        return date.toISOString().split('T')[0];
    }

    function updateExpiration() {
        const renewDate = renewDateInput.value;
        const renewType = renewTypeSelect.value;
        expirationInput.value = calculateExpiration(renewDate, renewType);
    }

    
    function updatePrice() {
        const serviceId = serviceSelect.value;
        const renewType = renewTypeSelect.value;

        if (!serviceId || !renewType) {
            priceInput.value = '';
            return;
        }

        const service = services.find(s => s.id == serviceId);
        if (!service) {
            priceInput.value = '';
            return;
        }

        let price = '';
        switch (renewType) {
            case 'annual':
                price = service.price;
                break;
            case 'mensual':
                price = service.mensual_price;
                break;
            case 'trimestre':
                price = service.trimestre_price;
                break;
            default:
                price = service.price;
        }

        priceInput.value = price ? `$${parseFloat(price).toFixed(2)}` : '';
    }

    renewDateInput.addEventListener('change', updateExpiration);
    serviceSelect.addEventListener('change', () => {
        updatePrice();
        updateExpiration(); // existing function to update expiration date
    });

    renewTypeSelect.addEventListener('change', () => {
        updatePrice();
        updateExpiration();
    });

    updateExpiration();
    updatePrice();
</script>

{{-- SweetAlert2 success alert --}}
@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false,
        position: 'top-end',
        toast: true,
    });
</script>
@endif
