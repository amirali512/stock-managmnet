@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Products Management</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Search Section -->
                    <div class="px-3 mb-3">
                        <form method="GET" action="{{ route('products.index') }}" class="row g-3">
                            <div class="col-md-10">
                                <label class="form-label">Search Products</label>
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name or description">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-3 mb-3">
                        @can('create products')
                            <a href="{{ route('products.create') }}" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i>Add New Product
                            </a>
                        @endcan
                    </div>

                    <!-- Products Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Product Name</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-center">Stock Quantity</th>
                                    <th class="text-center">Price</th>
                                    <th>Description</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $index => $product)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $product->name }}</h6>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ strtoupper($product->unit ?? 'kg') }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="{{ $product->stock_quantity <= 10 ? 'text-danger fw-bold' : '' }}">
                                                {{ $product->stock_quantity }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ $product->formatted_price }}</strong>
                                        </td>
                                        <td>
                                            <span>{{ \Illuminate\Support\Str::limit($product->description ?? 'N/A', 50) }}</span>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                @can('edit products')
                                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </a>
                                                @endcan
                                                @can('delete products')
                                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this product?')">
                                                            <i class="fas fa-trash me-1"></i>Delete
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-box text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No products found</h5>
                                                <p class="text-muted">Start by adding your first product</p>
                                                @can('create products')
                                                    <a href="{{ route('products.create') }}" class="btn btn-primary mt-2">
                                                        <i class="fas fa-plus me-2"></i>Add Product
                                                    </a>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="px-3 py-3">
                            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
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
