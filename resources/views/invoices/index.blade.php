@extends('layout')

@section('content')
<div class="card p-4 shadow">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📑 Invoices</h2>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-lg">+ Create Invoice</a>
    </div>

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
            @forelse($invoices as $invoice)
                @php 
                    $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true);
                    $invoiceTotal = collect($items)->sum(fn($i) => $i['quantity'] * $i['price']);
                @endphp
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td>{{ $invoice->customer_name }}</td>
                    <td>
                        <ul class="mb-0 ps-3">
                            @foreach($items as $item)
                                <li style="list-style:none;">
                                    {{ $item['name'] }} (x{{ $item['quantity'] }}) - ${{ number_format($item['price'], 2) }}
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="fw-bold text-success">${{ number_format($invoiceTotal, 2) }}</td>
                    <td class="text-center">
                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                        <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-info btn-sm">📄 PDF</a>
                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline delete-form">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm delete-btn">🗑️ Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No invoices found. Create one!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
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
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection