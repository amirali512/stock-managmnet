@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Sale - {{ $sale->invoice_number }}</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('sales.update', $sale) }}" method="POST" id="saleForm">
                            @csrf
                            @method('PUT')

                            <!-- Products Section -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6>Products</h6>
                                    <button type="button" class="btn btn-sm btn-success" id="addProductBtn">
                                        <i class="fas fa-plus me-1"></i>Add Product
                                    </button>
                                </div>
                                <div id="productsContainer">
                                    <!-- Products will be added here dynamically -->
                                </div>
                            </div>

                            <!-- Customer and Order Details Section -->
                            <div id="orderDetailsSection">
                                <hr class="my-4">
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Customer <span class="text-danger">*</span></label>
                                        <select class="form-control @error('customer_id') is-invalid @enderror" 
                                                name="customer_id" id="customer_id" required>
                                            <option value="">Select Customer</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}" {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }} - {{ $customer->number }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('customer_id')
                                            <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Sale Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('sale_date') is-invalid @enderror" 
                                               name="sale_date" value="{{ old('sale_date', $sale->sale_date->format('Y-m-d')) }}" required>
                                        @error('sale_date')
                                            <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                        <select class="form-control @error('payment_method') is-invalid @enderror" 
                                                name="payment_method" required>
                                            <option value="">Select method</option>
                                            <option value="cash" {{ old('payment_method', $sale->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="online" {{ old('payment_method', $sale->payment_method) == 'online' ? 'selected' : '' }}>Online</option>
                                        </select>
                                        @error('payment_method')
                                            <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Total Bill -->
                                <div class="card bg-gradient-info mt-3 mb-3">
                                    <div class="card-body">
                                        <div class="row text-white">
                                            <div class="col-md-6">
                                                <h6>Total Bill</h6>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <h4 id="totalBillDisplay">Rs 0.00</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-warning" id="submitBtn">
                                    <i class="fas fa-save me-2"></i>Update Sale
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productsContainer = document.getElementById('productsContainer');
    const addProductBtn = document.getElementById('addProductBtn');
    const totalBillDisplay = document.getElementById('totalBillDisplay');
    const products = @json($products);
    const saleItems = @json($sale->saleItems);
    let productCounter = 0;

    function addProductRow(itemData = null) {
        productCounter++;
        const productRow = document.createElement('div');
        productRow.className = 'card mb-3 product-row';
        productRow.dataset.index = productCounter;
        
        const selectedProductId = itemData ? itemData.product_id : '';
        const quantity = itemData ? itemData.quantity : 1;
        const freight = itemData ? itemData.freight : 0;
        
        productRow.innerHTML = `
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Product ${productCounter}</h6>
                    <button type="button" class="btn btn-sm btn-danger remove-product-btn">
                        <i class="fas fa-trash"></i> Remove
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Product <span class="text-danger">*</span></label>
                        <select class="form-control product-select" name="items[${productCounter}][product_id]" required>
                            <option value="">Select Product</option>
                            ${products.map(p => `
                                <option value="${p.id}" data-price="${p.price}" data-stock="${p.stock_quantity}" ${p.id == selectedProductId ? 'selected' : ''}>
                                    ${p.name} (${p.unit}) - Stock: ${p.stock_quantity}
                                </option>
                            `).join('')}
                        </select>
                        <small class="stock-info text-muted"></small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" min="1" class="form-control quantity-input" 
                               name="items[${productCounter}][quantity]" value="${quantity}" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Unit Price</label>
                        <input type="text" class="form-control price-display" readonly>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Freight</label>
                        <input type="number" step="0.01" min="0" class="form-control freight-input" 
                               name="items[${productCounter}][freight]" value="${freight}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal-display bg-light" readonly>
                    </div>
                </div>
            </div>
        `;
        
        productsContainer.appendChild(productRow);
        attachEventListeners(productRow);
        updateTotalBill();
    }

    function attachEventListeners(row) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');
        const priceDisplay = row.querySelector('.price-display');
        const freightInput = row.querySelector('.freight-input');
        const subtotalDisplay = row.querySelector('.subtotal-display');
        const stockInfo = row.querySelector('.stock-info');
        const removeBtn = row.querySelector('.remove-product-btn');

        function updateSubtotal() {
            const option = productSelect.options[productSelect.selectedIndex];
            const price = parseFloat(option?.getAttribute('data-price') || '0');
            const quantity = parseInt(quantityInput.value || '1');
            const freight = parseFloat(freightInput.value || '0');
            
            priceDisplay.value = 'Rs ' + price.toFixed(2);
            const subtotal = (price * quantity) + freight;
            subtotalDisplay.value = 'Rs ' + subtotal.toFixed(2);
            
            updateTotalBill();
        }

        function updateStock() {
            const option = productSelect.options[productSelect.selectedIndex];
            const stock = parseInt(option?.getAttribute('data-stock') || '0');
            stockInfo.textContent = stock ? `In stock: ${stock}` : '';
            
            if (stock && quantityInput.value) {
                const qty = parseInt(quantityInput.value);
                if (qty > stock) {
                    quantityInput.value = stock;
                    quantityInput.dispatchEvent(new Event('input'));
                }
            }
        }

        productSelect.addEventListener('change', () => {
            updateStock();
            updateSubtotal();
        });

        quantityInput.addEventListener('input', () => {
            const option = productSelect.options[productSelect.selectedIndex];
            const stock = parseInt(option?.getAttribute('data-stock') || '0');
            const qty = parseInt(quantityInput.value || '1');
            
            if (stock && qty > stock) {
                quantityInput.value = stock;
            }
            
            updateSubtotal();
        });

        freightInput.addEventListener('input', updateSubtotal);

        removeBtn.addEventListener('click', () => {
            row.remove();
            updateTotalBill();
        });

        // Initialize subtotal on load
        updateStock();
        updateSubtotal();
    }

    function updateTotalBill() {
        const rows = productsContainer.querySelectorAll('.product-row');
        let total = 0;
        
        rows.forEach(row => {
            const subtotalText = row.querySelector('.subtotal-display').value;
            const subtotal = parseFloat(subtotalText.replace('Rs ', '') || '0');
            total += subtotal;
        });
        
        totalBillDisplay.textContent = 'Rs ' + total.toFixed(2);
    }

    addProductBtn.addEventListener('click', () => addProductRow());
    
    // Load existing sale items
    if (saleItems && saleItems.length > 0) {
        saleItems.forEach(item => {
            addProductRow(item);
        });
    } else {
        addProductRow();
    }

    // Form validation
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        const rows = productsContainer.querySelectorAll('.product-row');
        if (rows.length === 0) {
            e.preventDefault();
            alert('Please add at least one product.');
            return false;
        }
        
        let hasValidProducts = false;
        rows.forEach(row => {
            const productSelect = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity-input').value;
            if (productSelect.value && quantity) {
                hasValidProducts = true;
            }
        });
        
        if (!hasValidProducts) {
            e.preventDefault();
            alert('Please fill in all required product fields.');
            return false;
        }
    });
});
</script>
@endsection


