<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Renew Service') }}
            </h2>
            <a href="{{ route('client.services.index') }}" 
               class="flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                {{ __('Back to Services') }}
            </a>
        </div>
    </x-slot>

    <div class="py-6" 
         x-data="renewForm({ 
            annualPrice: {{ $clientService->service->price ?? 0 }},
            mensualPrice: {{ $clientService->service->mensual_price ?? 0 }},
            trimestrePrice: {{ $clientService->service->trimestre_price ?? 0 }},
            selectedRenew: '{{ $clientService->service->renew_type ?? 'annual' }}'
        })">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">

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

                    <form method="POST" action="{{ route('client.services.renew.update', $clientService->id) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Service (Readonly) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Service') }}
                            </label>
                            <input type="text" readonly
                                value="{{ $clientService->service->service }} - {{ $clientService->service->type }}{{ $clientService->service->subtype ? ' (' . $clientService->service->subtype . ')' : '' }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 rounded-md shadow-sm sm:text-sm text-gray-900 dark:text-gray-100">
                        </div>

                        <!-- Custom Name (Readonly) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Custom Name') }}
                            </label>
                            <input type="text" readonly value="{{ $clientService->name }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 rounded-md shadow-sm sm:text-sm text-gray-900 dark:text-gray-100">
                        </div>

                        <!-- Renewal Date -->
                        <div>
                            <label for="date_renew" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Renewal Date') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="date_renew" name="date_renew" required
                                value="{{ old('date_renew', $clientService->date_renew->format('Y-m-d')) }}"
                                min="{{ now()->format('Y-m-d') }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100">
                        </div>

                        <!-- Renew Type & Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                {{ __('Renew Type & Price') }} <span class="text-red-500">*</span>
                            </label>
                            <select name="renew_type" id="renew_type" class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm sm:text-sm bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100"
                                    x-model="selectedRenew">
                                <option value="annual" x-text="'Annual - ' + formattedAnnual"></option>
                                <option value="mensual" x-text="'Mensual - ' + formattedMensual"></option>
                                <option value="trimestre" x-text="'Trimestre - ' + formattedTrimestre"></option>
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end space-x-4 pt-6">
                            <a href="{{ route('client.services.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                {{ __('Renew Service') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function renewForm(data) {
            return {
                annualPrice: data.annualPrice || 0,
                mensualPrice: data.mensualPrice || 0,
                trimestrePrice: data.trimestrePrice || 0,
                selectedRenew: data.selectedRenew || 'annual',

                get formattedAnnual() { return `$${parseFloat(this.annualPrice || 0).toFixed(2)}`; },
                get formattedMensual() { return `$${parseFloat(this.mensualPrice || 0).toFixed(2)}`; },
                get formattedTrimestre() { return `$${parseFloat(this.trimestrePrice || 0).toFixed(2)}`; },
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
