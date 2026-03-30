<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Client;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::with('client')->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        $products = Product::all();

         return view('invoices.create', compact('clients', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'products' => 'required|array',
        'products.*.id' => 'required|exists:products,id',
        'products.*.quantity' => 'required|integer|min:1',
    ]);

    $invoice = Invoice::create([
        'client_id' => $request->client_id,
        'date' => now(),
        'total' => 0, // we’ll calculate below
    ]);

    $total = 0;

    foreach ($request->products as $item) {
        $product = Product::find($item['id']);
        $lineTotal = $product->price * $item['quantity'];

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'product_id' => $product->id,
            'quantity' => $item['quantity'],
            'price' => $product->price,
            'total' => $lineTotal,
        ]);

        $total += $lineTotal;
    }

    $invoice->update(['total' => $total]);

    return redirect()->route('invoices.index')
        ->with('success', 'Invoice created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
         $invoice->load('client', 'items.product');

    return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        //
    }

    public function pdf(Invoice $invoice)
{
    $invoice->load('client', 'items.product');

    $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

    return $pdf->download('invoice_'.$invoice->id.'.pdf');
}

    



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
