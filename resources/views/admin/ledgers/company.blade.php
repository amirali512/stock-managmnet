@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building me-2"></i>Company Ledger
                    </h5>
                    @if($selectedCompany)
                        <a href="{{ route('ledgers.company.pdf', request()->all()) }}" class="btn btn-primary btn-sm no-print" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Download PDF
                        </a>
                    @endif
                </div>
                <div class="card-body px-0 pb-2">
                    <!-- Filter Section -->
                    <div class="px-3 mb-3 no-print">
                        <form method="GET" action="{{ route('ledgers.company') }}" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Select Company</label>
                                <select class="form-select" name="company_id" required>
                                    <option value="">Select Company</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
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

                    @if($selectedCompany)
                        <!-- Print Header -->
                        <div class="print-header" style="display: none;">
                            <h2 class="text-center">Company Ledger Report</h2>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>Company:</strong> {{ $selectedCompany->name }}</p>
                                    @if($selectedCompany->address)
                                        <p><strong>Address:</strong> {{ $selectedCompany->address }}</p>
                                    @endif
                                    @if($selectedCompany->phone_no)
                                        <p><strong>Phone:</strong> {{ $selectedCompany->phone_no }}</p>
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

                        <!-- Summary Cards -->
                        <div class="px-3 mb-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card bg-gradient-primary text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Payment Count</h6>
                                            <h3 class="mb-0">{{ $paymentCount }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-gradient-success text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Payments</h6>
                                            <h3 class="mb-0">Rs {{ number_format($totalPayments, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-gradient-warning text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Total Purchases</h6>
                                            <h3 class="mb-0">Rs {{ number_format($totalPurchases, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-gradient-{{ $netBalance > 0 ? 'danger' : 'info' }} text-black">
                                        <div class="card-body">
                                            <h6 class="text-black text-uppercase text-xs font-weight-bolder mb-2">Net Balance</h6>
                                            <h3 class="mb-0">Rs {{ number_format($netBalance, 2) }}</h3>
                                            <small class="text-xs">{{ $netBalance > 0 ? 'Company Owes' : 'Credit Balance' }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Company Info -->
                        <div class="px-3 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-2">Company Information</h6>
                                    <p class="mb-1"><strong>Name:</strong> {{ $selectedCompany->name }}</p>
                                    @if($selectedCompany->address)
                                        <p class="mb-1"><strong>Address:</strong> {{ $selectedCompany->address }}</p>
                                    @endif
                                    @if($selectedCompany->phone_no)
                                        <p class="mb-0"><strong>Phone:</strong> {{ $selectedCompany->phone_no }}</p>
                                    @endif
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
                                            <th class="text-end">Debit (Purchases)</th>
                                            <th class="text-end">Credit (Payments)</th>
                                            <th class="text-end">Running Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $runningBalance = 0;
                                        @endphp
                                        @forelse($allTransactions ?? [] as $transaction)
                                            @php
                                                $runningBalance = $runningBalance + $transaction['debit'] - $transaction['credit'];
                                            @endphp
                                            <tr>
                                                <td>{{ $transaction['date']->format('M d, Y') }}</td>
                                                <td>
                                                    @if($transaction['type'] == 'purchase')
                                                        <span class="badge bg-warning">Purchase</span>
                                                    @else
                                                        <span class="badge bg-info">Payment</span>
                                                    @endif
                                                </td>
                                                <td>{{ $transaction['description'] }}</td>
                                                <td class="text-end">
                                                    @if($transaction['debit'] > 0)
                                                        <span class="text-warning">Rs {{ number_format($transaction['debit'], 2) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    @if($transaction['credit'] > 0)
                                                        <span class="text-success">Rs {{ number_format($transaction['credit'], 2) }}</span>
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
                                                        <p class="text-muted">No purchases or payments recorded for this company in the selected date range.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    @if($allTransactions && $allTransactions->count() > 0)
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="3" class="text-end">Totals:</th>
                                                <th class="text-end text-warning">
                                                    Rs {{ number_format(collect($allTransactions)->sum('debit'), 2) }}
                                                </th>
                                                <th class="text-end text-success">
                                                    Rs {{ number_format(collect($allTransactions)->sum('credit'), 2) }}
                                                </th>
                                                <th class="text-end">
                                                    <strong class="{{ $netBalance > 0 ? 'text-danger' : 'text-success' }}">
                                                        Rs {{ number_format($netBalance, 2) }}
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
                            <i class="fas fa-building text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5 class="text-muted">Select a company to view ledger</h5>
                            <p class="text-muted">Choose a company from the dropdown above to view their transaction history and balances.</p>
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

