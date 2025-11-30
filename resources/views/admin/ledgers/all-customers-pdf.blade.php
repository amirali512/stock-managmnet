<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Customers Ledger Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .info-section {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }
        .summary-section {
            margin: 20px 0;
            padding: 15px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
        }
        .summary-row {
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        .summary-item {
            flex: 1;
        }
        .summary-label {
            font-size: 9px;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            page-break-inside: auto;
        }
        table th {
            background-color: #333;
            color: white;
            padding: 8px 6px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        table td {
            padding: 6px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        table thead {
            display: table-header-group;
        }
        table tfoot {
            display: table-footer-group;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .customer-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .customer-header {
            background-color: #e9ecef;
            padding: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
        }
        .customer-name {
            font-weight: bold;
            font-size: 13px;
            color: #333;
        }
        .customer-info {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
        @page {
            margin: 1.5cm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>All Customers Ledger Report</h1>
    </div>

    <div class="info-section">
        <div>
            <p><strong>Total Customers:</strong> {{ $allCustomersData->count() }}</p>
        </div>
        <div style="text-align: right;">
            <p><strong>Date Range:</strong> 
                {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('M d, Y') : 'All Time' }} - 
                {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('M d, Y') : 'Present' }}
            </p>
            <p><strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>

    <div class="summary-section">
        <div class="summary-row">
            <div class="summary-item">
                <div class="summary-label">Total Customers</div>
                <div class="summary-value">{{ $allCustomersData->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Sales</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('totalSales'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Payments</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('totalPayments'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Net Balance</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('closeBalance'), 2) }}</div>
            </div>
        </div>
    </div>

    @foreach($allCustomersData as $customerData)
        <div class="customer-section">
            <div class="customer-header">
                <div class="customer-name">{{ $customerData['customer']->name }}</div>
                <div class="customer-info">
                    Number: {{ $customerData['customer']->number }}
                    @if($customerData['customer']->address)
                        | Address: {{ $customerData['customer']->address }}
                    @endif
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 15%;">Date</th>
                        <th style="width: 10%;">Type</th>
                        <th style="width: 35%;">Description</th>
                        <th class="text-right" style="width: 13%;">Debit (Sales)</th>
                        <th class="text-right" style="width: 13%;">Credit (Payments)</th>
                        <th class="text-right" style="width: 14%;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $runningBalance = $customerData['openBalance'];
                    @endphp
                    @if($customerData['openBalance'] != 0)
                        <tr>
                            <td colspan="3"><strong>Opening Balance</strong></td>
                            <td class="text-right">-</td>
                            <td class="text-right">-</td>
                            <td class="text-right"><strong>Rs {{ number_format($customerData['openBalance'], 2) }}</strong></td>
                        </tr>
                    @endif
                    @forelse($customerData['transactions'] as $transaction)
                        @php
                            $runningBalance = $runningBalance + $transaction['debit'] - $transaction['credit'];
                        @endphp
                        <tr>
                            <td>{{ $transaction['date']->format('M d, Y') }}</td>
                            <td>
                                @if($transaction['type'] == 'sale')
                                    <span style="background-color: #28a745; color: white; padding: 2px 6px; border-radius: 3px; font-size: 9px;">Sale</span>
                                @else
                                    <span style="background-color: #17a2b8; color: white; padding: 2px 6px; border-radius: 3px; font-size: 9px;">Payment</span>
                                @endif
                            </td>
                            <td>{{ $transaction['description'] }}</td>
                            <td class="text-right">
                                @if($transaction['debit'] > 0)
                                    Rs {{ number_format($transaction['debit'], 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-right">
                                @if($transaction['credit'] > 0)
                                    Rs {{ number_format($transaction['credit'], 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-right">
                                <strong>Rs {{ number_format($runningBalance, 2) }}</strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No transactions in this period</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="3" class="text-right">Customer Totals:</td>
                        <td class="text-right">Rs {{ number_format($customerData['totalSales'], 2) }}</td>
                        <td class="text-right">Rs {{ number_format($customerData['totalPayments'], 2) }}</td>
                        <td class="text-right">Rs {{ number_format($customerData['closeBalance'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endforeach

    <div class="summary-section" style="margin-top: 30px;">
        <div class="summary-row">
            <div class="summary-item">
                <div class="summary-label">Grand Total - Open Balance</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('openBalance'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Grand Total - Sales</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('totalSales'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Grand Total - Payments</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('totalPayments'), 2) }}</div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Grand Total - Close Balance</div>
                <div class="summary-value">Rs {{ number_format($allCustomersData->sum('closeBalance'), 2) }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated report. Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>
</body>
</html>

