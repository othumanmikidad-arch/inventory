<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Clients</h3>
                <p class="text-2xl font-bold">{{ $clientsCount }}</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Products</h3>
                <p class="text-2xl font-bold">{{ $productsCount }}</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Invoices</h3>
                <p class="text-2xl font-bold">{{ $invoicesCount }}</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Revenue</h3>
                <p class="text-2xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>

            <div class="flex flex-wrap gap-4">

                <a href="{{ route('clients.index') }}"
                   class="bg-blue-500 text-white px-4 py-2 rounded">
                    Manage Clients
                </a>

                <a href="{{ route('products.index') }}"
                   class="bg-green-500 text-white px-4 py-2 rounded">
                    Manage Products
                </a>

                <a href="{{ route('invoices.index') }}"
                   class="bg-purple-500 text-white px-4 py-2 rounded">
                    View Invoices
                </a>

                <a href="{{ route('invoices.create') }}"
                   class="bg-red-500 text-white px-4 py-2 rounded">
                    + Create Invoice
                </a>

            </div>
        </div>

    </div>
</x-app-layout>