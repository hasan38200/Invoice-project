@extends('layout')

@section('content')
<div class="card p-4">
    <h2 class="mb-4">✏️ Edit Invoice</h2>

    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Customer Name -->
        <div class="mb-3">
            <label class="form-label fw-bold">Customer Name</label>
            <input type="text" name="customer_name" class="form-control" value="{{ $invoice->customer_name }}" required>
        </div>

        <!-- Items -->
        <h4 class="mt-4">📦 Items</h4>
        <table class="table table-bordered align-middle" id="itemsTable">
            <thead class="table-light">
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Price ($)</th>
                    <th>Total ($)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true); @endphp
                @foreach($items as $index => $item)
                <tr>
                    <td><input type="text" name="items[{{ $index }}][name]" class="form-control" value="{{ $item['name'] }}" required></td>
                    <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control quantity" value="{{ $item['quantity'] }}" min="1" required></td>
                    <td><input type="number" name="items[{{ $index }}][price]" class="form-control price" value="{{ $item['price'] }}" min="0" step="0.01" required></td>
                    <td class="item-total fw-bold">$0.00</td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item">🗑️</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="button" id="addItem" class="btn btn-secondary btn-sm">+ Add Item</button>

        <!-- Grand Total -->
        <div class="mt-4 text-end">
            <h4>Grand Total: <span id="grandTotal" class="text-success">$0.00</span></h4>
        </div>

        <button type="submit" class="btn btn-primary mt-3">💾 Update Invoice</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#itemsTable tbody');
    const addItemBtn = document.querySelector('#addItem');
    const grandTotalEl = document.querySelector('#grandTotal');

    function updateTotals() {
        let grandTotal = 0;
        tableBody.querySelectorAll('tr').forEach(row => {
            const qty = parseFloat(row.querySelector('.quantity').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;
            const itemTotal = qty * price;
            row.querySelector('.item-total').textContent = `$${itemTotal.toFixed(2)}`;
            grandTotal += itemTotal;
        });
        grandTotalEl.textContent = `$${grandTotal.toFixed(2)}`;
    }

    tableBody.addEventListener('input', function (e) {
        if (e.target.classList.contains('quantity') || e.target.classList.contains('price')) {
            updateTotals();
        }
    });

    addItemBtn.addEventListener('click', function () {
        const index = tableBody.querySelectorAll('tr').length;
        const newRow = `
            <tr>
                <td><input type="text" name="items[${index}][name]" class="form-control" required></td>
                <td><input type="number" name="items[${index}][quantity]" class="form-control quantity" value="1" min="1" required></td>
                <td><input type="number" name="items[${index}][price]" class="form-control price" value="0" min="0" step="0.01" required></td>
                <td class="item-total fw-bold">$0.00</td>
                <td><button type="button" class="btn btn-danger btn-sm remove-item">🗑️</button></td>
            </tr>
        `;
        tableBody.insertAdjacentHTML('beforeend', newRow);
    });

    tableBody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('tr').remove();
            updateTotals();
        }
    });

    updateTotals();
});
</script>
@endsection