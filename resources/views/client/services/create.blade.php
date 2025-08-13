<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-indigo-600 dark:text-indigo-400 leading-tight drop-shadow">
            {{ __('Add New Service') }}
        </h2>
        <a href="{{ route('client.services.index') }}" 
            class="flex items-center px-4 py-2 rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 text-white hover:from-indigo-600 hover:to-indigo-700 shadow-md transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            {{ __('Back to Services') }}
        </a>
    </div>
</x-slot>

<div class="py-10 px-4 sm:px-6 lg:px-8" 
        x-data="clientServiceForm()" 
        x-init="
        const firstOption = document.querySelector('#service_id option[value]:not([value=\'\'])');
        if(firstOption) {
            selectedServiceId = firstOption.value;
            updatePrice();
        }
        ">
    <div class="max-w-3xl mx-auto">
        <div class="p-8 rounded-2xl bg-white/30 dark:bg-gray-800/40 backdrop-blur-md border border-white/20 shadow-lg">
            <!-- Error Messages -->
            @if ($errors->any())
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        html: `{!! implode('<br>', $errors->all()) !!}`,
                    });
                </script>
            @endif

            <form method="POST" action="{{ route('client.services.store') }}" class="space-y-6">
                @csrf

                <!-- Service Selection -->
                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-1">
                        {{ __('Service') }} <span class="text-red-500">*</span>
                    </label>
                    <select id="service_id" name="service_id" x-model="selectedServiceId" @change="updatePrice" required
                        class="w-full rounded-lg border border-white/30 bg-white/40 dark:bg-gray-700/50 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 shadow-sm transition">
                        <option value="" disabled selected>{{ __('Select a Service') }}</option>
                        @foreach ($services->groupBy('service') as $serviceGroup => $serviceItems)
                            <optgroup label="{{ $serviceGroup }} Services">
                                @foreach ($serviceItems as $service)
                                    <option value="{{ $service->id }}"
                                        data-annual="{{ $service->price ?? 0 }}"
                                        data-mensual="{{ $service->mensual_price ?? 0 }}"
                                        data-trimestre="{{ $service->trimestre_price ?? 0 }}">
                                        {{ $service->full_name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <!-- Custom Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-1">
                        {{ __('Custom Name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                        value="{{ old('name') }}"
                        class="w-full rounded-lg border border-white/30 bg-white/40 dark:bg-gray-700/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 shadow-sm transition"
                        placeholder="{{ __('e.g. mydomain.com or Company VPS') }}">
                </div>

                <!-- Renewal Date -->
                <div>
                    <label for="date_renew" class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-1">
                        {{ __('Renewal Date') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="date_renew" name="date_renew" required 
                        value="{{ old('date_renew', now()->format('Y-m-d')) }}"
                        min="{{ now()->format('Y-m-d') }}"
                        class="w-full rounded-lg border border-white/30 bg-white/40 dark:bg-gray-700/50 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 shadow-sm transition">
                </div>

                <!-- Renewal Type & Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-1">
                        {{ __('Renew Type & Price') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="renew_type" id="renew_type"
                            class="w-full rounded-lg border border-white/30 bg-white/40 dark:bg-gray-700/50 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 shadow-sm transition"
                            x-model="selectedRenew" required>
                        <option value="annual" x-text="'Annual - ' + formattedAnnual"></option>
                        <option value="mensual" x-text="'Mensual - ' + formattedMensual"></option>
                        <option value="trimestre" x-text="'Trimestre - ' + formattedTrimestre"></option>
                    </select>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-1">
                        {{ __('Additional Notes') }}
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                        class="w-full rounded-lg border border-white/30 bg-white/40 dark:bg-gray-700/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 shadow-sm transition"
                        placeholder="{{ __('Any special instructions or details') }}">{{ old('notes') }}</textarea>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-4">
                    <a href="{{ route('client.services.index') }}" 
                        class="px-5 py-2 rounded-lg border border-white/20 bg-white/40 dark:bg-gray-700/50 text-gray-800 dark:text-gray-200 hover:bg-white/50 dark:hover:bg-gray-700 transition shadow-sm">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600 text-white font-medium shadow-md hover:from-indigo-600 hover:to-indigo-700 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition">
                        {{ __('Add Service') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script>
        function clientServiceForm() {
            return {
                selectedServiceId: '',
                selectedRenew: 'annual',
                annualPrice: 0,
                mensualPriceValue: 0,
                trimestrePriceValue: 0,

                get formattedAnnual() { return `$${parseFloat(this.annualPrice || 0).toFixed(2)}`; },
                get formattedMensual() { return `$${parseFloat(this.mensualPriceValue || 0).toFixed(2)}`; },
                get formattedTrimestre() { return `$${parseFloat(this.trimestrePriceValue || 0).toFixed(2)}`; },

                updatePrice() {
                    const option = document.querySelector(`#service_id option[value='${this.selectedServiceId}']`);
                    if (!option) return;

                    let annual = parseFloat(option.dataset.annual || 0);
                    let mensual = parseFloat(option.dataset.mensual || 0);
                    let trimestre = parseFloat(option.dataset.trimestre || 0);

                    if (!mensual && annual) mensual = (annual / 12) * 1.2;
                    if (!trimestre && annual) trimestre = (annual / 4) * 1.1;

                    this.annualPrice = annual;
                    this.mensualPriceValue = mensual;
                    this.trimestrePriceValue = trimestre;

                    if (!['annual','mensual','trimestre'].includes(this.selectedRenew)) {
                        this.selectedRenew = 'annual';
                    }
                }
            }
        }
    </script>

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
</x-app-layout>
