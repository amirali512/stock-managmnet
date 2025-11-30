@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-success shadow-success border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Record New Customer Payment</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('customer-payments.store') }}" method="POST" id="paymentForm">
                            @csrf
                            
                            <div class="row">
                                <!-- Customer Selection -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Customer <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <select class="form-control @error('customer_id') is-invalid @enderror" 
                                                name="customer_id" id="customer_id" required>
                                            <option value="">Select Customer</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }} ({{ $customer->number }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('customer_id')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payment Date -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                               name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                    </div>
                                    @error('payment_date')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Customer Balance Information -->
                            <div id="balanceInfo" class="alert alert-info d-none mb-3">
                                <h6 class="alert-heading mb-2">
                                    <i class="fas fa-info-circle me-2"></i>Customer Balance Information
                                </h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Total Sales:</strong>
                                        <span id="totalSales" class="ms-2">Rs 0.00</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Total Payments:</strong>
                                        <span id="totalPayments" class="ms-2">Rs 0.00</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Remaining Balance:</strong>
                                        <span id="remainingBalance" class="ms-2 fw-bold">Rs 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Amount -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Payment Amount <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <span class="input-group-text">Rs</span>
                                        <input type="number" step="0.01" min="0.01" 
                                               class="form-control @error('amount') is-invalid @enderror" 
                                               name="amount" id="amount" value="{{ old('amount') }}" required>
                                    </div>
                                    @error('amount')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <div class="input-group input-group-outline">
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              name="description" rows="4" placeholder="Enter payment description">{{ old('description') }}</textarea>
                                </div>
                                @error('description')
                                    <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('customer-payments.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn bg-gradient-success">
                                    <i class="fas fa-save me-2"></i>Record Payment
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
    const customerSelect = document.getElementById('customer_id');
    const balanceInfo = document.getElementById('balanceInfo');
    const totalSales = document.getElementById('totalSales');
    const totalPayments = document.getElementById('totalPayments');
    const remainingBalance = document.getElementById('remainingBalance');

    customerSelect.addEventListener('change', function() {
        const customerId = this.value;
        
        if (customerId) {
            // Show loading state
            balanceInfo.classList.remove('d-none');
            totalSales.textContent = 'Loading...';
            totalPayments.textContent = 'Loading...';
            remainingBalance.textContent = 'Loading...';

            // Fetch customer balance
            fetch('{{ route("customer-payments.balance") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ customer_id: customerId })
            })
            .then(response => response.json())
            .then(data => {
                totalSales.textContent = 'Rs ' + data.total_sales;
                totalPayments.textContent = 'Rs ' + data.total_payments;
                
                const balance = parseFloat(data.remaining_balance);
                remainingBalance.textContent = 'Rs ' + data.remaining_balance;
                
                // Highlight balance color
                if (balance > 0) {
                    remainingBalance.classList.remove('text-success', 'text-danger');
                    remainingBalance.classList.add('text-danger');
                } else if (balance < 0) {
                    remainingBalance.classList.remove('text-success', 'text-danger');
                    remainingBalance.classList.add('text-success');
                } else {
                    remainingBalance.classList.remove('text-success', 'text-danger');
                }
            })
            .catch(error => {
                console.error('Error fetching balance:', error);
                balanceInfo.classList.add('d-none');
            });
        } else {
            balanceInfo.classList.add('d-none');
        }
    });

    // Trigger change on page load if customer is pre-selected
    if (customerSelect.value) {
        customerSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection

