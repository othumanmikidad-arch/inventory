<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>

    <body class="font-sans antialiased bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-5 space-y-4">

        <h2 class="text-2xl font-bold mb-6">Invoice App</h2>

        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Dashboard
            </a>

            <a href="{{ route('clients.index') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Clients
            </a>

            <a href="{{ route('products.index') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Products
            </a>

            <a href="{{ route('invoices.index') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Invoices
            </a>

            <a href="{{ route('invoices.create') }}"
               class="block px-3 py-2 rounded bg-blue-600">
                + New Invoice
            </a>

        </nav>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="mt-6 w-full bg-red-500 py-2 rounded">
                Logout
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <div class="flex-1">

        <!-- Header -->
        <header class="bg-white shadow p-4">
            <h1 class="text-xl font-bold">
                {{ $header ?? 'Dashboard' }}
            </h1>
        </header>

        <!-- Page Content -->
        <main class="p-6">
            {{ $slot }}
        </main>

    </div>

</div>
    </body>
</html>
