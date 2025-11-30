@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-bill me-2"></i>Expenses Management
                    </h5>
                    <a href="{{ route('expenses.pdf', request()->all()) }}" class="btn btn-primary btn-sm no-print" target="_blank">
                        <i class="fas fa-file-pdf me-2"></i>Download PDF
                    </a>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Print Header -->
                    <div class="print-header" style="display: none;">
                        <h2 class="text-center">Expenses Report</h2>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Total Expenses:</strong> Rs {{ number_format($totalExpenses ?? 0, 2) }}</p>
                                <p><strong>Total Records:</strong> {{ $totalCount ?? 0 }}</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <p><strong>Date Range:</strong> 
                                    {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('M d, Y') : 'All Time' }} - 
                                    {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('M d, Y') : 'Present' }}
                                </p>
                                <p><strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    @if(isset($totalExpenses) || isset($totalCount))
                        <div class="px-3 mb-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-gradient-danger text-white">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Expenses</h6>
                                            <h3 class="mb-0">Rs {{ number_format($totalExpenses ?? 0, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-gradient-info text-white">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Records</h6>
                                            <h3 class="mb-0">{{ $totalCount ?? 0 }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Search and Filter Section -->
                    <div class="px-3 mb-3 no-print">
                        <form method="GET" action="{{ route('expenses.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by description">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Min Amount</label>
                                <input type="number" step="0.01" class="form-control" name="min_amount" value="{{ request('min_amount') }}" placeholder="Min">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Max Amount</label>
                                <input type="number" step="0.01" class="form-control" name="max_amount" value="{{ request('max_amount') }}" placeholder="Max">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100 mt-0" style="margin-top: 0 !important;">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="px-3 mb-3 no-print">
                        <a href="{{ route('expenses.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Add New Expense
                        </a>
                    </div>

                    <!-- Expenses Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Date</th>
                                    <th class="text-center">Amount</th>
                                    <th>Description</th>
                                    <th class="text-center">Created</th>
                                    <th class="text-center no-print">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $index => $expense)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($expenses->currentPage() - 1) * $expenses->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $expense->expense_date->format('M d, Y') }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong class="text-danger">{{ $expense->formatted_amount }}</strong>
                                        </td>
                                        <td>
                                            <span>{{ \Illuminate\Support\Str::limit($expense->description ?? 'N/A', 60) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $expense->created_at->format('M d, Y') }}</small>
                                        </td>
                                        <td class="align-middle text-center no-print">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this expense?')">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="fas fa-money-bill text-muted mb-3" style="font-size: 3rem;"></i>
                                                <h5 class="text-muted">No expenses found</h5>
                                                <p class="text-muted">Start by adding your first expense</p>
                                                <a href="{{ route('expenses.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Add Expense
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($expenses->hasPages())
                        <div class="px-3 py-3 no-print">
                            {{ $expenses->appends(request()->query())->links('pagination::bootstrap-5') }}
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

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    .print-header {
        display: block !important;
        margin-bottom: 20px;
        page-break-after: avoid;
    }
    
    body {
        font-size: 12px;
    }
    
    .card {
        border: none;
        box-shadow: none;
    }
    
    .card-header {
        display: none;
    }
    
    .table {
        font-size: 11px;
    }
    
    .table th,
    .table td {
        padding: 6px;
        border: 1px solid #ddd;
    }
    
    .card-body {
        padding: 10px;
    }
    
    @page {
        margin: 1cm;
    }
    
    .page-break {
        page-break-after: always;
    }
    
    .table-responsive {
        overflow: visible;
    }
}
</style>
@endsection

