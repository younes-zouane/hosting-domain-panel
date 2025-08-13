<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hosting & Domain Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    <header class="bg-white shadow">
        <div class="container mx-auto flex justify-between items-center px-4 py-4">
            <h1 class="text-2xl font-bold text-blue-600">BlinkAgency</h1>
            <nav>
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline mx-2">Log in</a>
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-24">
        <div class="container mx-auto text-center px-4">
            <h2 class="text-4xl font-extrabold mb-4">Manage Your Hosting & Domain Services</h2>
            <p class="text-lg mb-8">Easily monitor, renew, and control your services.</p>
            <a href="{{ route('login') }}" class="bg-white text-blue-600 px-6 py-3 rounded font-semibold hover:bg-gray-200">Get Started</a>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-4xl text-blue-600 mb-4">💻</div>
                    <h3 class="text-xl font-bold mb-2">Hosting Services</h3>
                    <p class="text-gray-600">Purchase and manage web hosting plans tailored for your needs.</p>
                </div>
                <div>
                    <div class="text-4xl text-green-600 mb-4">🌐</div>
                    <h3 class="text-xl font-bold mb-2">Domain Management</h3>
                    <p class="text-gray-600">Register, renew, and manage your domain names in one place.</p>
                </div>
                <div>
                    <div class="text-4xl text-purple-600 mb-4">📊</div>
                    <h3 class="text-xl font-bold mb-2">Client Dashboard</h3>
                    <p class="text-gray-600">Access your services, invoices, and renewals through a secure panel.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-100 text-center py-6 text-sm text-gray-500">
        &copy; {{ now()->year }} BlinkAgency. All rights reserved.
    </footer>

</body>
</html>
