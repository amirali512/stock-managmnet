<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Ledger Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            font-size: 24px;
            color: #333;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
        }
        .balance-summary {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background-color: #f5f5f5;
        }
        .balance-item {
            text-align: center;
        }
        .balance-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .balance-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th {
            background-color: #333;
            color: white;
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        table td {
            padding: 6px;
            border: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-sale {
            background-color: #28a745;
            color: white;
        }
        .badge-payment {
            background-color: #17a2b8;
            color: white;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Customer Ledger Report</h1>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div>
                <div><strong>Customer:</strong> {{ $selectedCustomer->name }}</div>
                <div><strong>Number:</strong> {{ $selectedCustomer->number }}</div>
                @if($selectedCustomer->address)
                    <div><strong>Address:</strong> {{ $selectedCustomer->address }}</div>
                @endif
            </div>
            <div style="text-align: right;">
                <div><strong>Date Range:</strong> 
                    {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('M d, Y') : 'All Time' }} - 
                    {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('M d, Y') : 'Present' }}
                </div>
                <div><strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}</div>
            </div>
        </div>
    </div>

    <div class="balance-summary">
        <div class="balance-item">
            <div class="balance-label">Open Balance</div>
            <div class="balance-value">Rs {{ number_format($openBalance, 2) }}</div>
        </div>
        <div class="balance-item">
            <div class="balance-label">Close Balance</div>
            <div class="balance-value">Rs {{ number_format($closeBalance, 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Description</th>
                <th class="text-right">Debit (Sales)</th>
                <th class="text-right">Credit (Payments)</th>
                <th class="text-right">Running Balance</th>
            </tr>
        </thead>
        <tbody>
            @php
                $runningBalance = $openBalance;
            @endphp
            @forelse($allTransactions as $transaction)
                @php
                    $runningBalance = $runningBalance + $transaction['debit'] - $transaction['credit'];
                @endphp
                <tr>
                    <td>{{ $transaction['date']->format('M d, Y') }}</td>
                    <td>
                        @if($transaction['type'] == 'sale')
                            <span class="badge badge-sale">Sale</span>
                        @else
                            <span class="badge badge-payment">Payment</span>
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
                    <td colspan="6" class="text-center">No transactions found</td>
                </tr>
            @endforelse
        </tbody>
        @if($allTransactions->count() > 0)
            <tfoot>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="3" class="text-right">Totals:</td>
                    <td class="text-right">Rs {{ number_format($allTransactions->sum('debit'), 2) }}</td>
                    <td class="text-right">Rs {{ number_format($allTransactions->sum('credit'), 2) }}</td>
                    <td class="text-right">Rs {{ number_format($closeBalance, 2) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>This is a computer-generated report. Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>
</body>
</html>


