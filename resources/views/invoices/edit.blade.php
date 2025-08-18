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
            <input type="text" name="customer_name" class="form-control" value="{{ $invoice->customer_name }}" required
                oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"
                placeholder="Enter customer name (letters only)">
        </div>

        <!-- Items -->
        <h4 class="mt-4">📦 Items</h4>

        @php
        // support both array cast and json string
        $items = is_array($invoice->items) ? $invoice->items : (json_decode($invoice->items, true) ?: []);
        @endphp

        <table class="table table-bordered align-middle" id="itemsTable">
            <thead class="table-light">
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Price ($)</th>
                    <th>Image</th>
                    <th>Total ($)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                <tr>
                    <td>
                        <input type="text" name="items[{{ $index }}][name]" class="form-control" required
                            value="{{ $item['name'] ?? '' }}"
                            oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
                    </td>
                    <td>
                        <input type="text" name="items[{{ $index }}][quantity]" class="form-control quantity" required
                            value="{{ $item['quantity'] ?? '1' }}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </td>
                    <td>
                        <input type="text" name="items[{{ $index }}][price]" class="form-control price" required
                            value="{{ $item['price'] ?? '0' }}"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                    </td>
                    <td>
                        <div class="dropzone item-dropzone" id="dropzone-{{ $index }}"></div>
                        <input type="hidden" name="items[{{ $index }}][image]" id="image-{{ $index }}"
                            value="{{ $item['image'] ?? '' }}">
                    </td>
                    <td class="item-total fw-bold">$0.00</td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item">🗑️</button></td>
                </tr>
                @empty
                <tr>
                    <td>
                        <input type="text" name="items[0][name]" class="form-control" required
                            oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')">
                    </td>
                    <td><input type="text" name="items[0][quantity]" class="form-control quantity" value="1" required
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                    <td><input type="text" name="items[0][price]" class="form-control price" value="0" required
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '')"></td>
                    <td>
                        <div class="dropzone item-dropzone" id="dropzone-0"></div>
                        <input type="hidden" name="items[0][image]" id="image-0" value="">
                    </td>
                    <td class="item-total fw-bold">$0.00</td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item">🗑️</button></td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <button type="button" id="addItem" class="btn btn-secondary btn-sm mt-2">+ Add Item</button>

        <!-- Grand Total -->
        <div class="mt-4 text-end">
            <h4>Grand Total: <span id="grandTotal" class="text-success">$0.00</span></h4>
        </div>

        <button type="submit" class="btn btn-primary mt-3">💾 Update Invoice</button>
    </form>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
@endif
</script>
<script>
Dropzone.autoDiscover = false;

function initDropzone(index, existingImageUrl = null) {
    const dzEl = document.querySelector('#dropzone-' + index);
    if (!dzEl) return;

    const hiddenInput = document.getElementById('image-' + index);

    const dz = new Dropzone(dzEl, {
        url: "{{ route('invoices.upload') }}",
        method: "post",
        maxFiles: 1,
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
        paramName: "file", // ✅ must match controller $request->file('file')
        dictDefaultMessage: "Drop or click to upload image",
        init: function() {
            if (existingImageUrl) {
                const mockFile = { name: "Existing Image", size: 12345 };
                this.emit("addedfile", mockFile);
                this.emit("thumbnail", mockFile, existingImageUrl);
                this.emit("complete", mockFile);
                this.files.push(mockFile);
            }
        },
        success: function(file, response) {
            if (response && response.filePath) {
                hiddenInput.value = response.filePath;
                console.log('Uploaded ->', response.filePath);
            } else {
                console.error('Invalid server response:', response);
            }
        },
        removedfile: function(file) {
            if (file.previewElement) file.previewElement.remove();
            hiddenInput.value = '';
        }
    });
}
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#itemsTable tbody');
    const addItemBtn = document.querySelector('#addItem');
    const grandTotalEl = document.querySelector('#grandTotal');

    // Build JS array of existing items (server-provided)
    const existingItems = @json($items);

    const storageBase = "{{ asset('storage') }}";

    // Initialize Dropzones for existing rows
    existingItems.forEach((it, idx) => {
        const imagePath = it.image ? (storageBase + '/' + it.image) : null;
        initDropzone(idx, imagePath);
    });

     
    if (existingItems.length === 0) initDropzone(0);

    function updateTotals() {
        let grandTotal = 0;
        tableBody.querySelectorAll('tr').forEach(row => {
            const qtyEl = row.querySelector('.quantity');
            const priceEl = row.querySelector('.price');
            const qty = parseFloat(qtyEl ? qtyEl.value : 0) || 0;
            const price = parseFloat(priceEl ? priceEl.value : 0) || 0;
            const itemTotal = qty * price;
            const totalCell = row.querySelector('.item-total');
            if (totalCell) totalCell.textContent = `$${itemTotal.toFixed(2)}`;
            grandTotal += itemTotal;
        });
        grandTotalEl.textContent = `$${grandTotal.toFixed(2)}`;
    }

    addItemBtn.addEventListener('click', function() {
        const index = tableBody.querySelectorAll('tr').length;
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td><input type="text" name="items[${index}][name]" class="form-control" required
                oninput="this.value=this.value.replace(/[^A-Za-z\\s]/g,'')" placeholder="Item name (letters only)"></td>
            <td><input type="text" name="items[${index}][quantity]" class="form-control quantity" value="1" required
                oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="Quantity (numbers only)"></td>
            <td><input type="text" name="items[${index}][price]" class="form-control price" value="0" required
                oninput="this.value=this.value.replace(/[^0-9.]/g,'')" placeholder="Price (numbers or decimals)"></td>
            <td>
                <div class="dropzone item-dropzone" id="dropzone-${index}"></div>
                <input type="hidden" name="items[${index}][image]" id="image-${index}" value="">
            </td>
            <td class="item-total fw-bold">$0.00</td>
            <td><button type="button" class="btn btn-danger btn-sm remove-item">🗑️</button></td>
        `;
        tableBody.appendChild(newRow);
        initDropzone(index);
    });

    // Remove item
    tableBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            const row = e.target.closest('tr');
            if (row) row.remove();
            updateTotals();
        }
    });

    // Update totals on input
    tableBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity') || e.target.classList.contains('price')) {
            updateTotals();
        }
    });

    updateTotals();
});
</script>
<style>
    .dz-image img {
    object-fit: cover;
    height: 100%;
    width: 100%;
}
</style>
@endsection