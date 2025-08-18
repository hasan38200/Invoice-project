@extends('layout')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📑 Invoices</h2>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-lg shadow-sm">+ Create Invoice</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total Amount</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
                @php 
                    $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true);
                    $invoiceTotal = collect($items)->sum(fn($i) => $i['quantity'] * $i['price']);
                @endphp
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td class="fw-semibold">{{ $invoice->customer_name }}</td>
                    <td>
                        @if(count($items) > 4)
                            <!-- Clean Accordion -->
                            <div class="accordion custom-accordion" id="accordion{{ $invoice->id }}">
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header" id="heading{{ $invoice->id }}">
                                        <button class="accordion-button collapsed simple-accordion-btn" type="button" 
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $invoice->id }}" 
                                            aria-expanded="false" aria-controls="collapse{{ $invoice->id }}">
                                             View All Items ({{ count($items) }})
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $invoice->id }}" class="accordion-collapse collapse" 
                                         aria-labelledby="heading{{ $invoice->id }}" data-bs-parent="#accordion{{ $invoice->id }}">
                                        <div class="accordion-body">
                                            <ul class="mb-0 ps-0" style="list-style: none;">
                                                @foreach($items as $item)
                                                    <li class="py-1">
                                                        <span class="fw-bold">{{ $item['name'] }}</span> 
                                                        <span class="text-muted">(x{{ $item['quantity'] }})</span> - 
                                                        <span class="fw-semibold">${{ number_format($item['price'], 2) }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <ul class="mb-0 ps-0" style="list-style: none;">
                                @foreach($items as $item)
                                    <li class="py-1">
                                        <span class="fw-bold">{{ $item['name'] }}</span> 
                                        <span class="text-muted">(x{{ $item['quantity'] }})</span> - 
                                        <span class="fw-semibold">${{ number_format($item['price'], 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                    <td class="fw-bold text-success">
                        ${{ number_format($invoiceTotal, 2) }}
                    </td>
                    <td class="text-center">
                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-sm shadow-sm">✏️ Edit</a>
                        <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-info btn-sm shadow-sm">📄 PDF</a>
                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline delete-form">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm delete-btn shadow-sm">🗑️ Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<style>
    /* Clean Accordion Button Styling */
    .simple-accordion-btn {
        background: #fff;
        color: #333;
        font-weight: 600;
        border: 1px solid #ddd;
        border-radius: 6px;
        transition: all 0.3s ease;
        padding: 8px 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }
    .simple-accordion-btn:not(.collapsed) {
        background: #f8f9fa;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .simple-accordion-btn:hover {
        background: #f1f1f1;
    }

    /* Accordion Body */
    .accordion-body {
        background: #fff;
        border: 1px solid #e1e1e1;
        border-radius: 6px;
        padding: 12px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            let form = this.closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "This invoice will be deleted permanently!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection