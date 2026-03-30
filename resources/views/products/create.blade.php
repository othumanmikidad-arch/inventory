<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Add Product</h2>
    </x-slot>

    <div class="p-6 max-w-lg">

        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Name"
                class="w-full border p-2 rounded">

            <input type="text" name="price" placeholder="Price"
                class="w-full border p-2 rounded">

            <textarea name="description" placeholder="Description"
                class="w-full border p-2 rounded"></textarea>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Save
            </button>
        </form>

    </div>
</x-app-layout>