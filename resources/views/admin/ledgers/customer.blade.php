@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book me-2"></i>Customer Ledger
                    </h5>
                    @if((isset($selectedCustomer) && $selectedCustomer) || (isset($showAllCustomers) && $showAllCustomers))
                        <a href="{{ route('ledgers.customer.pdf', request()->all()) }}" class="btn btn-primary btn-sm no-print" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Download PDF
                        </a>
                    @endif
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Filter Section -->
                    <div class="px-3 mb-3 no-print">
                        <form method="GET" action="{{ route('ledgers.customer') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Customer Name</label>
                                <select class="form-select" name="customer_id">
                                    <option value="">All Customers</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->number }})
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

                    @if(isset($showAllCustomers) && $showAllCustomers)
                        <!-- All Customers Summary -->
                        <div class="px-3 mb-3">
                            <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-3">All Customers Ledger Summary</h6>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="card bg-gradient-info text-black">
                                        <div class="card-body">
                                            <div class="row text-black">
                                                <div class="col-md-3 text-center">
                                                    <h6 class="text-black text-xs mb-1">Total Customers</h6>
                                                    <h3 class="mb-0">{{ $allCustomersData->count() }}</h3>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h6 class="text-black text-xs mb-1">Total Sales</h6>
                                                    <h3 class="mb-0">Rs {{ number_format($allCustomersData->sum('totalSales'), 2) }}</h3>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h6 class="text-black text-xs mb-1">Total Payments</h6>
                                                    <h3 class="mb-0">Rs {{ number_format($allCustomersData->sum('totalPayments'), 2) }}</h3>
                                                </div>
                                                <div class="col-md-3 text-center">
                                                    <h6 class="text-black text-xs mb-1">Net Balance</h6>
                                                    <h3 class="mb-0">Rs {{ number_format($allCustomersData->sum('closeBalance'), 2) }}</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- All Customers Table -->
                        <div class="px-3">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Customer</th>
                                            <th>Number</th>
                                            <th class="text-end">Open Balance</th>
                                            <th class="text-end">Total Sales</th>
                                            <th class="text-end">Total Payments</th>
                                            <th class="text-end">Close Balance</th>
                                            <th class="text-center">Transactions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($allCustomersData as $customerData)
                                            <tr>
                                                <td>
                                                    <strong>{{ $customerData['customer']->name }}</strong>
                                                    @if($customerData['customer']->address)
                                                        <br><small class="text-muted">{{ $customerData['customer']->address }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $customerData['customer']->number }}</td>
                                                <td class="text-end">
                                                    <span class="{{ $customerData['openBalance'] > 0 ? 'text-danger' : ($customerData['openBalance'] < 0 ? 'text-success' : 'text-dark') }}">
                                                        Rs {{ number_format($customerData['openBalance'], 2) }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="text-success">Rs {{ number_format($customerData['totalSales'], 2) }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="text-danger">Rs {{ number_format($customerData['totalPayments'], 2) }}</span>
                                                </td>
                                                <td class="text-end">
                                                    <strong class="{{ $customerData['closeBalance'] > 0 ? 'text-danger' : ($customerData['closeBalance'] < 0 ? 'text-success' : 'text-dark') }}">
                                                        Rs {{ number_format($customerData['closeBalance'], 2) }}
                                                    </strong>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info">{{ $customerData['transactions']->count() }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="fas fa-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                                                        <h5 class="text-muted">No customer data found</h5>
                                                        <p class="text-muted">No transactions recorded for any customers in the selected date range.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if($allCustomersData->count() > 0)
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="2" class="text-end">Totals:</th>
                                                <th class="text-end">Rs {{ number_format($allCustomersData->sum('openBalance'), 2) }}</th>
                                                <th class="text-end text-success">Rs {{ number_format($allCustomersData->sum('totalSales'), 2) }}</th>
                                                <th class="text-end text-danger">Rs {{ number_format($allCustomersData->sum('totalPayments'), 2) }}</th>
                                                <th class="text-end">
                                                    <strong>Rs {{ number_format($allCustomersData->sum('closeBalance'), 2) }}</strong>
                                                </th>
                                                <th class="text-center">{{ $allCustomersData->sum(fn($c) => $c['transactions']->count()) }}</th>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @elseif($selectedCustomer)
                        <!-- Print Header -->
                        <div class="print-header" style="display: none;">
                            <h2 class="text-center">Customer Ledger Report</h2>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>Customer:</strong> {{ $selectedCustomer->name }}</p>
                                    <p><strong>Number:</strong> {{ $selectedCustomer->number }}</p>
                                    @if($selectedCustomer->address)
                                        <p><strong>Address:</strong> {{ $selectedCustomer->address }}</p>
                                    @endif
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

                        <!-- Balance Summary -->
                        <div class="px-3 mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-gradient-primary text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Open Balance</h6>
                                            <h3 class="mb-0">Rs {{ number_format($openBalance, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-gradient-success text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Close Balance</h6>
                                            <h3 class="mb-0">Rs {{ number_format($closeBalance, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-gradient-info text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Customer Info</h6>
                                            <p class="mb-0 text-sm">{{ $selectedCustomer->name }}</p>
                                            <p class="mb-0 text-sm">{{ $selectedCustomer->number }}</p>
                                            @if($selectedCustomer->address)
                                                <p class="mb-0 text-sm">{{ $selectedCustomer->address }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction History -->
                        <div class="px-3">
                            <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-3">Transaction History</h6>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Description</th>
                                            <th class="text-end">Debit (Sales)</th>
                                            <th class="text-end">Credit (Payments)</th>
                                            <th class="text-end">Running Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $runningBalance = $openBalance;
                                        @endphp
                                        @forelse($allTransactions ?? [] as $transaction)
                                            @php
                                                $runningBalance = $runningBalance + $transaction['debit'] - $transaction['credit'];
                                            @endphp
                                            <tr>
                                                <td>{{ $transaction['date']->format('M d, Y') }}</td>
                                                <td>
                                                    @if($transaction['type'] == 'sale')
                                                        <span class="badge bg-success">Sale</span>
                                                    @else
                                                        <span class="badge bg-info">Payment</span>
                                                    @endif
                                                </td>
                                                <td>{{ $transaction['description'] }}</td>
                                                <td class="text-end">
                                                    @if($transaction['debit'] > 0)
                                                        <span class="text-success">Rs {{ number_format($transaction['debit'], 2) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($transaction['credit'] > 0)
                                                        <span class="text-danger">Rs {{ number_format($transaction['credit'], 2) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <strong class="{{ $runningBalance > 0 ? 'text-danger' : ($runningBalance < 0 ? 'text-success' : 'text-dark') }}">
                                                        Rs {{ number_format($runningBalance, 2) }}
                                                    </strong>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="fas fa-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                                                        <h5 class="text-muted">No transactions found</h5>
                                                        <p class="text-muted">No sales or payments recorded for this customer in the selected date range.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if($allTransactions && $allTransactions->count() > 0)
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="3" class="text-end">Totals:</th>
                                                <th class="text-end text-success">
                                                    Rs {{ number_format(collect($allTransactions)->sum('debit'), 2) }}
                                                </th>
                                                <th class="text-end text-danger">
                                                    Rs {{ number_format(collect($allTransactions)->sum('credit'), 2) }}
                                                </th>
                                                <th class="text-end">
                                                    <strong>Rs {{ number_format($closeBalance, 2) }}</strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    @endif
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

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
    
    .badge {
        border: 1px solid #000;
        padding: 2px 6px;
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
}
</style>
@endsection

