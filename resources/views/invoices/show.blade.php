<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Invoice #{{ $invoice->id }}</h2>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto bg-white shadow rounded">

        <!-- Client Info -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold">Client</h3>
            <p>{{ $invoice->client->name }}</p>
            <p>{{ $invoice->client->email }}</p>
        </div>

        <!-- Invoice Info -->
        <div class="mb-6">
            <p><strong>Date:</strong> {{ $invoice->date }}</p>
        </div>

        <!-- Items Table -->
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Product</th>
                    <th class="p-2">Qty</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($invoice->items as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item->product->name }}</td>
                    <td class="p-2">{{ $item->quantity }}</td>
                    <td class="p-2">{{ number_format($item->price, 2) }}</td>
                    <td class="p-2">{{ number_format($item->total, 2) }}</td>
                </tr>

               
                @endforeach
            </tbody>

            <tfoot>
                <tr class="bg-gray-100">
                    <td colspan="3" class="p-2 text-right font-bold">Grand Total</td>
                    <td class="p-2 font-bold">
                        {{ number_format($invoice->total, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>

         <a href="{{ route('invoices.pdf', $invoice->id) }}"
                      class="bg-red-500 text-white px-4 py-2 rounded">
                        Download PDF
                 </a>

    </div>
</x-app-layout>