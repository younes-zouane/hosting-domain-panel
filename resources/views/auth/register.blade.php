<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-950 text-white px-4">
        <div class="relative z-10 w-full max-w-3xl bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl p-10 border border-white/20">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/blink.png') }}" alt="Logo" class="h-16">
            </div>

            <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-blue-400 via-purple-500 to-pink-400 bg-clip-text text-transparent drop-shadow-lg">Create Your Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="name" :value="__('Name')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <x-text-input id="name" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="text" name="name" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <x-text-input id="email" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <x-input-label for="category_id" :value="__('Category')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <select name="category_id" class="mt-1 w-full bg-gray-800 text-white border-gray-700 rounded-md" required>
                            <option value="">-- choose --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <x-input-label for="activity_id" :value="__('Activity')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <select name="activity_id" class="mt-1 w-full bg-gray-800 text-white border-gray-700 rounded-md" required>
                            <option value="">-- choose --</option>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}" @selected(old('activity_id') == $activity->id)>
                                    {{ $activity->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('activity_id')" class="mt-2 text-red-400" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="address" :value="__('Address')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <x-text-input id="address" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="text" name="address" :value="old('address')" required />
                        <x-input-error :messages="$errors->get('address')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <x-text-input id="password" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="password" name="password" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm text-white/80 tracking-wide font-medium" />
                        <x-text-input id="password_confirmation" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="password" name="password_confirmation" required />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
                    </div>
                </div>

                <div class="flex items-center justify-between mt-8">
                    <a class="text-sm text-gray-400 hover:underline" href="{{ route('login') }}">
                        Already registered?
                    </a>

                    <x-primary-button class="w-full justify-center py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-pink-500 hover:to-purple-500 transition duration-300 shadow-lg shadow-indigo-500/30 text-white font-semibold rounded-md">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
