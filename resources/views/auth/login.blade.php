<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 bg-cover bg-center bg-no-repeat relative text-white" style="background-image: url('{{ asset('images/blink.png') }}');">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
            <div class="relative z-10 w-full max-w-md bg-white/10 backdrop-blur-md rounded-2xl shadow-2xl p-8 space-y-6 border border-white/20">
                <div class="flex justify-center">
                    <img src="{{ asset('images/blink.png') }}" alt="Logo" class="h-16">
                </div>

                <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-blue-400 via-purple-500 to-pink-400 bg-clip-text text-transparent drop-shadow-lg">Welcome Back</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <x-input-label for="email" :value="__('Email')" class="text-sm text-white/80 tracking-wide font-medium" />
                            <x-text-input id="email" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="email" name="email" :value="old('email')" required autofocus />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                        </div>

                        <div>
                            <x-input-label for="password" :value="__('Password')" class="text-sm text-white/80 tracking-wide font-medium" />
                            <x-text-input id="password" class="mt-1 w-full bg-gray-800 text-white border-gray-700" type="password" name="password" required />
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-4 text-sm">
                        <label class="inline-flex items-center text-gray-400">
                            <input type="checkbox" name="remember" class="rounded border-gray-600 text-blue-500 focus:ring-blue-500 mr-2">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-blue-400 hover:underline" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <div class="mt-6">
                        <x-primary-button class="w-full justify-center py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-pink-500 hover:to-purple-500 transition duration-300 shadow-lg shadow-indigo-500/30 text-white font-semibold rounded-md">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
