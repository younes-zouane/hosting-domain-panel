@php
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $isClient = $user->hasRole('client');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <!-- User Information -->
                        <div>
                            <h2 class="text-lg font-medium text-gray-900">Profile Information</h2>
                            <p class="mt-1 text-sm text-gray-600">Update your account's profile information and email address.</p>
                        </div>

                        <div class="mt-6 space-y-6">
                            <!-- Name -->
                            <div>
                                <x-input-label for="name" :value="__('Name')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" 
                                    :value="old('name', $user->name)" required autofocus autocomplete="name" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <!-- Email -->
                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" 
                                    :value="old('email', $user->email)" required autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>

                            <!-- Client Information -->
                            @if($isClient && $client)
                                <div class="border-t pt-6">
                                    <h2 class="text-lg font-medium text-gray-900">Client Information</h2>
                                    
                                    <!-- Address -->
                                    <div class="mt-4">
                                        <x-input-label for="address" :value="__('Address')" />
                                        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" 
                                            :value="old('address', $client->address)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                                    </div>

                                    <!-- Category -->
                                    <div class="mt-4">
                                        <x-input-label for="category_id" :value="__('Category')" />
                                        <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            @foreach($categories->unique('name') as $category)
                                                <option value="{{ $category->id }}" 
                                                    @selected(old('category_id', $client->category_id) == $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                                    </div>

                                    <!-- Activity -->
                                    <div class="mt-4">
                                        <x-input-label for="activity_id" :value="__('Activity')" />
                                        <select id="activity_id" name="activity_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            @foreach($activities->unique('name') as $activity)
                                                <option value="{{ $activity->id }}" 
                                                    @selected(old('activity_id', $client->activity_id) == $activity->id)>
                                                    {{ $activity->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error class="mt-2" :messages="$errors->get('activity_id')" />
                                    </div>
                                </div>
                            @endif

                            <div class="flex items-center gap-4 mt-6">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>

                                @if (session('status') === 'profile-updated')
                                    <p
                                        x-data="{ show: true }"
                                        x-show="show"
                                        x-transition
                                        x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-gray-600"
                                    >{{ __('Saved.') }}</p>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Password and Delete Account Forms remain the same -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>