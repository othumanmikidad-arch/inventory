<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Invoices</h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('invoices.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            + Create Invoice
        </a>


        <table class="w-full mt-4 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">#</th>
                    <th class="p-2">Client</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach($invoices as $invoice)
                <tr class="border-t">
                    <td class="p-2">{{ $invoice->id }}</td>
                    <td class="p-2">{{ $invoice->client->name }}</td>
                    <td class="p-2">{{ $invoice->date }}</td>
                </tr>

                
        <td class="p-2">
          <a href="{{ route('invoices.show', $invoice->id) }}"
              class="text-blue-600">
                   View
           </a>
        </td>

        
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>