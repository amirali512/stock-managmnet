@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Payments Management</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Search and Filter Section -->
                    <div class="px-3 mb-3">
                        <form method="GET" action="{{ route('customer-payments.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Customer</label>
                                <select class="form-select" name="customer_id">
                                    <option value="">All Customers</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-3 mb-3">
                        <a href="{{ route('customer-payments.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Record New Payment
                        </a>
                    </div>

                    <!-- Payments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Customer</th>
                                    <th class="text-center">Amount</th>
                                    <th>Description</th>
                                    <th class="text-center">Payment Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $index => $payment)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($payments->currentPage() - 1) * $payments->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $payment->customer->name }}</h6>
                                            <small class="text-muted">{{ $payment->customer->number }}</small>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ $payment->formatted_amount }}</strong>
                                        </td>
                                        <td>
                                            <span>{{ \Illuminate\Support\Str::limit($payment->description ?? 'N/A', 50) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $payment->payment_date->format('M d, Y') }}</small>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('customer-payments.show', $payment) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                                <a href="{{ route('customer-payments.edit', $payment) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('customer-payments.destroy', $payment) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this payment?')">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-money-bill-wave text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No payments found</h5>
                                                <p class="text-muted">Start by recording your first customer payment</p>
                                                <a href="{{ route('customer-payments.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Record Payment
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($payments->hasPages())
                        <div class="px-3 py-3">
                            {{ $payments->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed top-0 end-0 m-3';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="material-icons text-sm me-2">check_circle</i>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            document.body.appendChild(toast);
            
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        });
    </script>
@endif
@endsection

