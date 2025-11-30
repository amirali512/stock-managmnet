@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>Product Ledger
                    </h5>
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Filter Section -->
                    <div class="px-3 mb-3">
                        <form method="GET" action="{{ route('products.ledger') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Product <span class="text-danger">*</span></label>
                                <select class="form-select" name="product_id" required>
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->unit }})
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
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100 mt-0" style="margin-top: 0 !important;">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    @if($selectedProduct)
                        <!-- Product Info Summary -->
                        <div class="px-3 mb-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card bg-gradient-info text-black">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <h6 class="text-black text-xs mb-1">Product Name</h6>
                                                    <h5 class="mb-0">{{ $selectedProduct->name }}</h5>
                                                </div>
                                                <div class="col-md-2">
                                                    <h6 class="text-black text-xs mb-1">Unit</h6>
                                                    <h5 class="mb-0">{{ $selectedProduct->unit }}</h5>
                                                </div>
                                                <div class="col-md-2">
                                                    <h6 class="text-black text-xs mb-1">Current Stock</h6>
                                                    <h5 class="mb-0">{{ $selectedProduct->stock_quantity }}</h5>
                                                </div>
                                                <div class="col-md-2">
                                                    <h6 class="text-black text-xs mb-1">Price</h6>
                                                    <h5 class="mb-0">{{ $selectedProduct->formatted_price }}</h5>
                                                </div>
                                                <div class="col-md-3">
                                                    <h6 class="text-black text-xs mb-1">Date Range</h6>
                                                    <h6 class="mb-0">
                                                        {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('M d, Y') : 'All Time' }} - 
                                                        {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('M d, Y') : 'Present' }}
                                                    </h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Cards -->
                        <div class="px-3 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-gradient-success text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Sales</h6>
                                            <h3 class="mb-0">{{ $salesRecords->count() }} Records</h3>
                                            <p class="mb-0 text-sm">Total Qty: {{ $salesRecords->sum('quantity') }}</p>
                                            <p class="mb-0 text-sm">Total Amount: Rs {{ number_format($salesRecords->sum('subtotal'), 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-gradient-primary text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Purchases</h6>
                                            <h3 class="mb-0">{{ $purchaseRecords->count() }} Records</h3>
                                            <p class="mb-0 text-sm">Total Qty: {{ $purchaseRecords->sum('quantity') }}</p>
                                            <p class="mb-0 text-sm">Total Amount: Rs {{ number_format($purchaseRecords->sum('amount'), 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-gradient-info text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Net Movement</h6>
                                            <h3 class="mb-0">
                                                @php
                                                    $netQty = $purchaseRecords->sum('quantity') - $salesRecords->sum('quantity');
                                                    $netAmount = $purchaseRecords->sum('amount') - $salesRecords->sum('subtotal');
                                                @endphp
                                                Qty: {{ $netQty > 0 ? '+' : '' }}{{ $netQty }}
                                            </h3>
                                            <p class="mb-0 text-sm">Amount: Rs {{ number_format($netAmount, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Combined Transaction History -->
                        <div class="px-3">
                            <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-3">Transaction History</h6>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Invoice/Ref</th>
                                            <th>Customer/Company</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-end">Freight</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($allRecords as $record)
                                            <tr>
                                                <td>{{ $record['date']->format('M d, Y') }}</td>
                                                <td>
                                                    @if($record['type'] == 'sale')
                                                        <span class="badge bg-success">Sale</span>
                                                    @else
                                                        <span class="badge bg-primary">Purchase</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($record['type'] == 'sale')
                                                        {{ $record['data']['invoice_number'] }}
                                                    @else
                                                        Purchase #{{ $record['data']['purchase']->id }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($record['type'] == 'sale')
                                                        {{ $record['data']['customer_name'] }}
                                                    @else
                                                        {{ $record['data']['company_name'] }}
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <strong>{{ $record['data']['quantity'] }}</strong>
                                                </td>
                                                <td class="text-end">
                                                    @if($record['type'] == 'sale')
                                                        Rs {{ number_format($record['data']['price'], 2) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($record['type'] == 'sale')
                                                        Rs {{ number_format($record['data']['freight'], 2) }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <strong>
                                                        @if($record['type'] == 'sale')
                                                            Rs {{ number_format($record['data']['subtotal'], 2) }}
                                                        @else
                                                            Rs {{ number_format($record['data']['amount'], 2) }}
                                                        @endif
                                                    </strong>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="fas fa-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                                                        <h5 class="text-muted">No transactions found</h5>
                                                        <p class="text-muted">No sales or purchases recorded for this product in the selected date range.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if($allRecords->count() > 0)
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="4" class="text-end">Totals:</th>
                                                <th class="text-center">{{ $allRecords->sum(fn($r) => $r['data']['quantity']) }}</th>
                                                <th colspan="2"></th>
                                                <th class="text-end">
                                                    <strong>
                                                        Rs {{ number_format($salesRecords->sum('subtotal') + $purchaseRecords->sum('amount'), 2) }}
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="px-3 py-5 text-center">
                            <i class="fas fa-box text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Select a product to view ledger</h5>
                            <p class="text-muted">Choose a product from the dropdown above to view its sales and purchase history.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

