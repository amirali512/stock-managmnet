@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customers Management</h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Search Section -->
                    <div class="px-3 mb-3">
                        <form method="GET" action="{{ route('customers.index') }}" class="row g-3">
                            <div class="col-md-10">
                                <label class="form-label">Search Customers</label>
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name, number, or address">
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
                        <a href="{{ route('customers.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Add New Customer
                        </a>
                    </div>

                    <!-- Customers Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Address</th>
                                    <th class="text-center">Created</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $index => $customer)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($customers->currentPage() - 1) * $customers->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>
                                            <h6 class="mb-0">{{ $customer->name }}</h6>
                                        </td>
                                        <td>
                                            <span>{{ $customer->number }}</span>
                                        </td>
                                        <td>
                                            <span>{{ $customer->address ?? 'N/A' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $customer->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td class="align-middle text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this customer?')">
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
                                                <i class="fas fa-user-friends text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No customers found</h5>
                                                <p class="text-muted">Start by adding your first customer</p>
                                                <a href="{{ route('customers.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Add Customer
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($customers->hasPages())
                        <div class="px-3 py-3">
                            {{ $customers->appends(request()->query())->links('pagination::bootstrap-5') }}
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

