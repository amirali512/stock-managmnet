<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expenses Report</title>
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
            display: flex;
            justify-content: space-between;
        }
        .summary-cards {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 15px;
            background-color: #f5f5f5;
        }
        .summary-item {
            text-align: center;
        }
        .summary-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-value {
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
        <h1>Expenses Report</h1>
    </div>

    <div class="info-section">
        <div>
            <div><strong>Total Expenses:</strong> Rs {{ number_format($totalExpenses, 2) }}</div>
            <div><strong>Total Records:</strong> {{ $totalCount }}</div>
        </div>
        <div style="text-align: right;">
            <div><strong>Date Range:</strong> 
                {{ $request->start_date ? \Carbon\Carbon::parse($request->start_date)->format('M d, Y') : 'All Time' }} - 
                {{ $request->end_date ? \Carbon\Carbon::parse($request->end_date)->format('M d, Y') : 'Present' }}
            </div>
            @if($request->search)
                <div><strong>Search:</strong> {{ $request->search }}</div>
            @endif
            @if($request->min_amount || $request->max_amount)
                <div><strong>Amount Range:</strong> 
                    {{ $request->min_amount ? 'Rs ' . number_format($request->min_amount, 2) : 'Min' }} - 
                    {{ $request->max_amount ? 'Rs ' . number_format($request->max_amount, 2) : 'Max' }}
                </div>
            @endif
            <div><strong>Generated:</strong> {{ now()->format('M d, Y h:i A') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Date</th>
                <th class="text-right">Amount</th>
                <th>Description</th>
                <th class="text-center">Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $expense->expense_date->format('M d, Y') }}</td>
                    <td class="text-right">
                        <strong>Rs {{ number_format($expense->amount, 2) }}</strong>
                    </td>
                    <td>{{ $expense->description ?? 'N/A' }}</td>
                    <td class="text-center">{{ $expense->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No expenses found</td>
                </tr>
            @endforelse
        </tbody>
        @if($expenses->count() > 0)
            <tfoot>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="2" class="text-right">Total:</td>
                    <td class="text-right">Rs {{ number_format($totalExpenses, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>This is a computer-generated report. Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>
</body>
</html>


