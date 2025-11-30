@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Purchases Management</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Search and Filter Section -->
                    <div class="px-3 mb-3">
                        <form method="GET" action="{{ route('purchases.index') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by company, product, or description">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Company</label>
                                <select class="form-select" name="company_id">
                                    <option value="">All Companies</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Product</label>
                                <select class="form-select" name="product_id">
                                    <option value="">All Products</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-3 mb-3">
                        <a href="{{ route('purchases.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Add New Purchase
                        </a>
                    </div>

                    <!-- Purchases Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Company</th>
                                    <th>Product</th>
                                    <!-- <th class="text-center">Product ID</th> -->
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Amount</th>
                                    <th>Description</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $index => $purchase)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($purchases->currentPage() - 1) * $purchases->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $purchase->company->name }}</h6>
                                        </td>
                                        <td>
                                            <span>{{ $purchase->product->name }}</span>
                                        </td>
                                        <!-- <td class="text-center">
                                            <strong>{{ $purchase->product_id }}</strong>
                                        </td> -->
                                        <td class="text-center">
                                            <span>{{ $purchase->quantity }}</span>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ $purchase->formatted_amount }}</strong>
                                        </td>
                                        <td>
                                            <span>{{ \Illuminate\Support\Str::limit($purchase->description ?? 'N/A', 50) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $purchase->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this purchase?')">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-shopping-cart text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No purchases found</h5>
                                                <p class="text-muted">Start by adding your first purchase</p>
                                                <a href="{{ route('purchases.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Add Purchase
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($purchases->hasPages())
                        <div class="px-3 py-3">
                            {{ $purchases->appends(request()->query())->links('pagination::bootstrap-5') }}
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
            // Show success message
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
            
            // Remove toast after it's hidden
            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        });
    </script>
@endif
@endsection

