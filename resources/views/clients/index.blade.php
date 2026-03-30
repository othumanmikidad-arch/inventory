<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Clients</h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('clients.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            + Add Client
        </a>

        <table class="w-full mt-4 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Name</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($clients as $client)
                <tr class="border-t">
                    <td class="p-2">{{ $client->name }}</td>
                    <td class="p-2">{{ $client->email }}</td>
                    <td class="p-2">
                        <a href="{{ route('clients.show', $client->id) }}"
                           class="text-blue-600">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>