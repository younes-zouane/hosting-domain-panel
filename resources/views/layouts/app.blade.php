<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data 
      x-init="
        if (localStorage.getItem('color-theme') === 'dark' || 
            (!localStorage.getItem('color-theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
      " 
      class="dark:bg-gray-900">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hosting&DomainName') }}</title>
        <script>
            (function() {
                try {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-image: url('{{ asset('images/blink.png') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
            .bg-overlay {
                background-color: rgba(0, 0, 0, 0.6);
                min-height: 100vh;
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border-radius: 1rem;
                padding: 2rem;
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
                animation: fadeIn 0.8s ease-in;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>

    <body class="text-gray-900 dark:text-gray-100">
        <div class="bg-overlay">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-gray-900 dark:bg-gray-800 shadow text-white dark:text-gray-100">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="w-full min-h-screen">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    {{ $slot }}
                </div>
            </main>
        </div>

        @stack('scripts')

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="//unpkg.com/alpinejs" defer></script>

        <!-- Dark mode toggle script -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const userPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const localStorageTheme = localStorage.getItem('color-theme');

            if (localStorageTheme === 'dark' || (!localStorageTheme && userPrefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }

            const toggleBtn = document.getElementById('theme-toggle');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    document.documentElement.classList.toggle('dark');
                    const isDark = document.documentElement.classList.contains('dark');
                    localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
                });
            }
        });
        </script>

        <script>
            @if (session('status'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('status') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @elseif ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ $errors->first() }}',
                    showConfirmButton: true
                });
            @endif
        </script>
    </body>
</html>
