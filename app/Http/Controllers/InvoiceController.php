<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ✅ Show all invoices
    public function index()
    {
        $invoices = Invoice::where('user_id', Auth::id())->get();
        return view('invoices.index', compact('invoices'));
    }

    // ✅ Show create form
    public function create()
    {
        return view('invoices.create');
    }

    // ✅ Store new invoice
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'items'         => 'required|array|min:1',
            'items.*.name'  => 'required|regex:/^[A-Za-z\s]+$/',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        Invoice::create([
            'user_id'       => Auth::id(),
            'customer_name' => $request->customer_name,
            'items'         => $request->items,
        ]);

        return redirect()->route('invoices.index')->with('success', '✅ Invoice created successfully!');
    }

    // ✅ Edit invoice
    public function edit(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        return view('invoices.edit', compact('invoice'));
    }

    // ✅ Update invoice
    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeAccess($invoice);

        $request->validate([
            'customer_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'items'         => 'required|array|min:1',
            'items.*.name'  => 'required|regex:/^[A-Za-z\s]+$/',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $invoice->update([
            'customer_name' => $request->customer_name,
            'items'         => $request->items,
        ]);

        return redirect()->route('invoices.index')->with('success', '✏️ Invoice updated successfully!');
    }

    // ✅ Delete invoice
    public function destroy(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', '🗑️ Invoice deleted successfully!');
    }

    // ✅ Download invoice PDF
    public function downloadPDF(Invoice $invoice)
    {
        $this->authorizeAccess($invoice);
        $pdf = PDF::loadView('invoices.pdf', compact('invoice'));
        return $pdf->download('invoice-' . $invoice->id . '.pdf');
    }

    // ✅ Access check
    private function authorizeAccess($invoice)
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }
    }
}