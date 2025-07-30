@extends('layout')

@section('content')
<div class="card p-4 shadow-lg">
    <h2 class="mb-4">+ Create Invoice</h2>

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

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

       
        <div class="mb-3">
            <label class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control" 
                   placeholder="Enter customer name" value="{{ old('customer_name') }}" required 
                   oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">
        </div>

        
        <h5>Invoice Items</h5>
        <div id="items-wrapper">
            <div class="d-flex gap-2 mb-2 item-row">
                <input type="text" name="items[0][name]" class="form-control" 
                       placeholder="Item Name" required 
                       oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')">

                <input type="number" name="items[0][quantity]" class="form-control" 
                       placeholder="Quantity" value="1" min="1" required 
                       oninput="this.value=this.value.replace(/[^0-9]/g,'')">

                <input type="text" name="items[0][price]" class="form-control" 
                       placeholder="Price" value="0" required 
                       oninput="this.value=this.value.replace(/[^0-9.]/g,'')">

                <button type="button" class="btn btn-danger remove-item">Remove</button>
            </div>
        </div>

        <button type="button" class="btn btn-success mt-2" id="add-item">+ Add Item</button>

   
        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Save Invoice</button>
        </div>
    </form>
</div>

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