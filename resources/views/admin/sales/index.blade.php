@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Sales Records</h5>
                    <div>
                        <a href="{{ route('sales.create') }}" class="btn btn-light"><i class="fas fa-plus"></i> New Sale</a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('sales.index') }}" class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Customer</label>
                            <select class="form-select" name="customer_id">
                                <option value="">All Customers</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (string)request('customer_id') === (string)$customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Min Amount</label>
                            <input type="number" step="0.01" class="form-control" name="min_amount" value="{{ request('min_amount') }}" placeholder="0.00">
                        </div>
                        <div class="col-md-12 d-flex gap-2 align-items-end">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="stats-card">
                                <div class="stats-number">{{ number_format($totalRecords) }}</div>
                                <div class="stats-label">Total Records</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stats-card">
                                <div class="stats-number">{{ number_format($totalAmount, 2) }}</div>
                                <div class="stats-label">Total Amount</div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Date</th>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Products</th>
                                    <th class="text-center">Items</th>
                                    <th class="text-end">Freight</th>
                                    <th class="text-end">Total</th>
                                    <th>Payment</th>
                                    <th>Sold By</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sales as $index => $sale)
                                    <tr>
                                        <td class="text-center">
                                            <strong>{{ ($sales->currentPage() - 1) * $sales->perPage() + $index + 1 }}</strong>
                                        </td>
                                        <td>{{ $sale->sale_date?->format('Y-m-d') }}</td>
                                        <td>{{ $sale->invoice_number }}</td>
                                        <td>{{ $sale->customer?->name ?? $sale->customer_name }}</td>
                                        <td>
                                            @if($sale->saleItems->count() > 0)
                                                @foreach($sale->saleItems as $item)
                                                    <span class="badge bg-info">{{ $item->product->name }} ({{ $item->quantity }})</span>
                                                @endforeach
                                            @else
                                                {{ $sale->product?->name ?? ('#'.$sale->product_id) }}
                                                @if($sale->quantity)
                                                    <span class="badge bg-info">Qty: {{ $sale->quantity }}</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($sale->saleItems->count() > 0)
                                                {{ $sale->saleItems->count() }}
                                            @else
                                                {{ $sale->quantity ?? '-' }}
                                            @endif
                                        </td>
                                        <td class="text-end">Rs {{ number_format($sale->freight ?? 0, 2) }}</td>
                                        <td class="text-end"><strong>Rs {{ number_format($sale->amount, 2) }}</strong></td>
                                        <td>{{ ucfirst($sale->payment_method) }}</td>
                                        <td>{{ $sale->user?->name }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('sales.invoice', $sale->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-file-invoice me-1"></i>Invoice
                                                </a>
                                                <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this sale? This will restore stock quantities.')">
                                                        <i class="fas fa-trash me-1"></i>Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="11" class="text-center text-muted">No sales found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $sales->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



