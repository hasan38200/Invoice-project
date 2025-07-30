@extends('layout')

@section('content')
<div class="card p-4 shadow-lg">
    <h2 class="mb-4">✏️ Edit Invoice</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Customer Name -->
        <div class="mb-3">
            <label class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control"
                   value="{{ old('customer_name', $invoice->customer_name) }}" required 
                   oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">
        </div>

        <!-- Items Section -->
        <h5>Invoice Items</h5>
        <div id="items-wrapper">
            @php $items = is_array($invoice->items) ? $invoice->items : json_decode($invoice->items, true); @endphp
            @foreach($items as $index => $item)
            <div class="d-flex gap-2 mb-2 item-row">
                <input type="text" name="items[{{ $index }}][name]" class="form-control" 
                       value="{{ $item['name'] }}" required 
                       oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">

                <input type="number" name="items[{{ $index }}][quantity]" class="form-control" 
                       value="{{ $item['quantity'] }}" min="1" required 
                       oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                <input type="text" name="items[{{ $index }}][price]" class="form-control" 
                       value="{{ $item['price'] }}" required 
                       oninput="this.value=this.value.replace(/[^0-9.]/g,'')">

                <button type="button" class="btn btn-danger remove-item">Remove</button>
            </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-success mt-2" id="add-item">+ Add Item</button>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Update Invoice</button>
        </div>
    </form>
</div>

<!-- Script for Adding/Removing Items -->
<script>
document.getElementById('add-item').addEventListener('click', function () {
    const wrapper = document.getElementById('items-wrapper');
    const index = wrapper.children.length;
    const newRow = document.createElement('div');
    newRow.classList.add('d-flex', 'gap-2', 'mb-2', 'item-row');
    newRow.innerHTML = `
        <input type="text" name="items[${index}][name]" class="form-control"
            placeholder="Item Name" required
            oninput="this.value=this.value.replace(/[^A-Za-z\\s]/g,'')">
        <input type="number" name="items[${index}][quantity]" class="form-control"
            placeholder="Quantity" value="1" min="1" required
            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
        <input type="text" name="items[${index}][price]" class="form-control"
            placeholder="Price" value="0" required
            oninput="this.value=this.value.replace(/[^0-9.]/g,'')">
        <button type="button" class="btn btn-danger remove-item">Remove</button>
    `;
    wrapper.appendChild(newRow);

    newRow.querySelector('.remove-item').addEventListener('click', () => newRow.remove());
});

document.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', function () {
        this.parentElement.remove();
    });
});
</script>
@endsection