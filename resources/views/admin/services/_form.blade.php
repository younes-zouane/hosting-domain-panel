@csrf

@php
    $selectedService = old('service', $service->service ?? 'Hosting');
    $selectedType = old('type', $service->type ?? '');
    $selectedSubtype = old('subtype', $service->subtype ?? '');
    $selectedPrice = old('price', $service->price ?? 0);
@endphp

<div
    x-data="{
        service: '{{ $selectedService }}',
        hostingTypes: @js($hostingTypes),
        domainTypes: @js($domainTypes),
        selectedType: '{{ $selectedType }}',
        selectedSubtype: '{{ $selectedSubtype }}',
        annualPrice: {{ $selectedPrice }},
        showSubtypeField: false,

        get types() {
            return this.service === 'Hosting'
                ? Object.keys(this.hostingTypes)
                : Object.keys(this.domainTypes).filter(t => t !== 'ccTLDs');
        },
        get subtypes() {
            if (this.service === 'Hosting') {
                return this.hostingTypes[this.selectedType] || [];
            } else {
                if (this.selectedType === 'ccTLDs') return [];
                return this.domainTypes[this.selectedType] || [];
            }
        },

        get mensualPrice() {
            return this.annualPrice ? (this.annualPrice / 12 * 1.2).toFixed(2) : 0;
        },
        get trimestrePrice() {
            return this.annualPrice ? (this.annualPrice / 4 * 1.1).toFixed(2) : 0;
        },

        updateSubtypeVisibility() {
            this.showSubtypeField = (this.service === 'DomainName' && this.selectedType === 'ccTLDs');
            if (!this.showSubtypeField && this.$refs.subtypeInput) {
                this.$refs.subtypeInput.value = '';
            }
        },

        init() {
            this.updateSubtypeVisibility();
            this.$watch('selectedType', () => this.updateSubtypeVisibility());
            this.$watch('service', () => {
                this.selectedType = '';
                this.updateSubtypeVisibility();
            });
        }
    }"
    class="space-y-4"
>
    {{-- Service --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Service</label>
        <select name="service" x-model="service" class="mt-1 block w-full border-gray-300 rounded-md" required>
            <option value="Hosting">Hosting</option>
            <option value="DomainName">Domain Name</option>
        </select>
        @error('service') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    {{-- Main Type --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Type</label>
        <select name="type" x-model="selectedType" class="mt-1 block w-full border-gray-300 rounded-md" required>
            <option value="" disabled>Select a type</option>
            <template x-for="t in types" :key="t">
                <option x-text="t" :value="t"></option>
            </template>
        </select>
        @error('type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    {{-- Subtype --}}
    <div x-show="!showSubtypeField && subtypes.length > 0">
        <label class="block text-sm font-medium text-gray-700">
            <span x-text="service === 'Hosting' ? 'Provider' : 'TLD'"></span>
        </label>
        <select name="subtype" x-model="selectedSubtype" class="mt-1 block w-full border-gray-300 rounded-md">
            <option value="" disabled>Select an option</option>
            <template x-for="st in subtypes" :key="st">
                <option x-text="st" :value="st"></option>
            </template>
        </select>
        @error('subtype') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    {{-- ccTLD Free Input --}}
    <div x-show="showSubtypeField">
        <label class="block text-sm font-medium text-gray-700">Country Code (e.g., .us, .uk)</label>
        <input type="text" name="subtype" x-ref="subtypeInput"
               class="mt-1 block w-full border-gray-300 rounded-md"
               placeholder=".us" x-model="selectedSubtype">
        @error('subtype') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    {{-- Annual Price --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Annual Price ($)</label>
        <input type="number" name="price" x-model.number="annualPrice" step="0.01" min="0"
               class="mt-1 block w-full border-gray-300 rounded-md" required>
        @error('price') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        <p class="mt-1 text-sm text-gray-500">
            Mensual: <span x-text="mensualPrice"></span> $ | Trimestre: <span x-text="trimestrePrice"></span> $
        </p>
    </div>

    {{-- Hidden Calculated Prices --}}
    <input type="hidden" name="mensual_price" :value="mensualPrice">
    <input type="hidden" name="trimestre_price" :value="trimestrePrice">

    <div class="pt-4 flex justify-end">
        <a href="{{ route('admin.services.index') }}" class="px-4 py-2 bg-gray-200 rounded mr-2">Cancel</a>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ $submitLabel }}</button>
    </div>
</div>

{{-- SweetAlert2 for success --}}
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
