<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Add Client</h2>
    </x-slot>

    <div class="p-6 max-w-lg">

        <form action="{{ route('clients.store') }}" method="POST" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Name"
                class="w-full border p-2 rounded">

            <input type="email" name="email" placeholder="Email"
                class="w-full border p-2 rounded">

            <input type="text" name="phone" placeholder="Phone"
                class="w-full border p-2 rounded">

            <input type="text" name="address" placeholder="Address"
                class="w-full border p-2 rounded">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Save
            </button>
        </form>

    </div>
</x-app-layout>