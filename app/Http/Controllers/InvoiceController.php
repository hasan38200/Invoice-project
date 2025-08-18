<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{

    
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $invoices = Invoice::where('user_id', Auth::id())->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
{
    $validatedData = $request->validate([
        'customer_name'    => 'required|string|max:255',
        'items'            => 'required|array',
        'items.*.name'     => 'required|string|max:255',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price'    => 'required|numeric|min:0',
        'items.*.image'    => 'nullable|string|max:255',
    ]);

    $items = [];
    foreach ($request->items as $index => $item) {
        $imagePath = $item['image'] ?? null;

        // ✅ Check if an image file was uploaded for this item
        if ($request->hasFile("items.$index.image_file")) {
            $imagePath = $request->file("items.$index.image_file")->store('uploads', 'public'); // goes to public/storage/uploads
        }

        $items[] = [
            'name'     => $item['name'],
            'quantity' => $item['quantity'],
            'price'    => $item['price'],
            'image'    => $imagePath,
        ];
    }

    $invoice = Invoice::create([
        'user_id'       => Auth::id(),
        'customer_name' => $validatedData['customer_name'],
        'items'         => json_encode($items),
        'image'         => $items[0]['image'] ?? null, // optional: first item's image as invoice image
    ]);

    return redirect()->route('invoices.index', $invoice->id)
        ->with('success', '✅ Invoice created successfully!');
}
    // ✅ Edit invoice
    public function edit(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        return view('invoices.edit', compact('invoice'));
    }

    // ✅ Update invoice with images
public function update(Request $request, Invoice $invoice)
{
    $this->authorizeAccess($invoice);

    $validatedData = $request->validate([
        'customer_name'    => 'required|string|max:255',
        'items'            => 'required|array',
        'items.*.name'     => 'required|string|max:255',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price'    => 'required|numeric|min:0',
         'image'            => 'nullable|string|max:255', // ✅ Added for main invoice image column
        'items.*.image'    => 'nullable|string|max:255',
    ]);

    $items = [];
    foreach ($request->items as $index => $item) {
    // Keep existing image path if available
    $imagePath = $item['image'] ?? null;

    // ✅ Check if file actually exists in request
    if ($request->hasFile("items.$index.image_file")) {
        $imagePath = $request->file("items.$index.image_file")->store('uploads', 'public');
    }

    $items[] = [
        'name'     => $item['name'],
        'quantity' => $item['quantity'],
        'price'    => $item['price'],
        'image'    => $imagePath, // stored path or existing
    ];
}

// ✅ Store both JSON and invoice-level image if needed
$invoice->update([
    'user_id'       => Auth::id(),
    'customer_name' => $validatedData['customer_name'],
    'items'         => json_encode($items),
    'image'         => $items[0]['image'] ?? $invoice->image, // optional: first item's image as invoice image
]);
    return redirect()->route('invoices.index', $invoice->id)->with('success', '✅ Invoice updated successfully!');
}

    // ✅ Delete invoice
    public function destroy(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', '🗑️ Invoice deleted successfully!');
    }


    public function downloadPDF(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        $items = json_decode($invoice->items, true);
        $itemsChunks = array_chunk($items, 6); 

        $pdf = PDF::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'itemsChunks' => $itemsChunks,
        ])->setPaper('A4', 'portrait');

        return $pdf->download('invoice-' . $invoice->id . '.pdf');
    }
public function upload(Request $request)
{
    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('uploads', 'public');
        return response()->json(['filePath' => $path]); // ✅ matches JS
    }
    return response()->json(['error' => 'No file uploaded'], 400);
}
   
    private function authorizeAccess($invoice)
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
    }
}