<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Create Invoice</h2>
    </x-slot>

    <div class="p-6 max-w-2xl">

        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf

            <select name="client_id" class="w-full border p-2 rounded mb-4">
                <option value="">Select Client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>

            <h3 class="font-bold mb-2">Products</h3>

            @foreach($products as $product)
                <div class="flex items-center gap-4 mb-2">
                    <input type="checkbox" name="products[{{ $loop->index }}][id]" value="{{ $product->id }}">
                    <span>{{ $product->name }} (${{ $product->price }})</span>
                    <input type="number" name="products[{{ $loop->index }}][quantity]" value="1" min="1" class="border p-1 w-16">
                </div>
            @endforeach

            <button class="bg-green-500 text-white px-4 py-2 rounded mt-4">
                Create Invoice
            </button>
        </form>

    </div>
</x-app-layout>