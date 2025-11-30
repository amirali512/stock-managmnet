<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Payment;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CompanyLedgerController extends Controller
{
    /**
     * Display company ledger with filters.
     */
    public function index(Request $request)
    {
        $companies = Company::orderBy('name')->get();
        $selectedCompany = null;
        $paymentCount = 0;
        $totalPayments = 0;
        $totalPurchases = 0;
        $netBalance = 0;
        $paymentHistory = [];
        $purchaseHistory = [];
        $allTransactions = collect();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($request->filled('company_id')) {
            $selectedCompany = Company::findOrFail($request->input('company_id'));
            $companyId = $selectedCompany->id;

            // Get payment history within date range (if provided)
            $paymentsQuery = Payment::where('company_id', $companyId)
                ->orderBy('created_at', 'desc');

            if ($startDate) {
                $paymentsQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $paymentsQuery->whereDate('created_at', '<=', $endDate);
            }

            $paymentHistory = $paymentsQuery->get();

            // Get purchase history within date range (if provided)
            $purchasesQuery = Purchase::where('company_id', $companyId)
                ->with('product')
                ->orderBy('created_at', 'desc');

            if ($startDate) {
                $purchasesQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $purchasesQuery->whereDate('created_at', '<=', $endDate);
            }

            $purchaseHistory = $purchasesQuery->get();

            // Calculate totals
            $paymentCount = $paymentHistory->count();
            $totalPayments = $paymentHistory->sum('amount');
            $totalPurchases = $purchaseHistory->sum('amount');
            
            // Net balance = Purchases - Payments (what company owes)
            $netBalance = $totalPurchases - $totalPayments;

            // Merge and sort by date
            $allTransactions = collect();
            
            foreach ($purchaseHistory as $purchase) {
                $allTransactions->push([
                    'date' => $purchase->created_at,
                    'type' => 'purchase',
                    'description' => 'Purchase - ' . ($purchase->product->name ?? 'N/A') . ' (Qty: ' . $purchase->quantity . ')',
                    'debit' => $purchase->amount,
                    'credit' => 0,
                    'data' => $purchase,
                ]);
            }

            foreach ($paymentHistory as $payment) {
                $allTransactions->push([
                    'date' => $payment->created_at,
                    'type' => 'payment',
                    'description' => $payment->description ?? 'Payment to Company',
                    'debit' => 0,
                    'credit' => $payment->amount,
                    'data' => $payment,
                ]);
            }

            // Sort by date descending
            $allTransactions = $allTransactions->sortByDesc(function ($item) {
                return $item['date']->format('Y-m-d H:i:s');
            })->values();
        }

        return view('admin.ledgers.company', compact(
            'companies',
            'selectedCompany',
            'paymentCount',
            'totalPayments',
            'totalPurchases',
            'netBalance',
            'paymentHistory',
            'purchaseHistory',
            'allTransactions'
        ));
    }

    /**
     * Generate PDF for company ledger.
     */
    public function pdf(Request $request)
    {
        if (!$request->filled('company_id')) {
            return redirect()->route('ledgers.company')
                ->with('error', 'Please select a company to generate PDF.');
        }

        $selectedCompany = Company::findOrFail($request->input('company_id'));
        $companyId = $selectedCompany->id;
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $paymentsQuery = Payment::where('company_id', $companyId)
            ->orderBy('created_at', 'desc');

        if ($startDate) {
            $paymentsQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $paymentsQuery->whereDate('created_at', '<=', $endDate);
        }

        $paymentHistory = $paymentsQuery->get();

        $purchasesQuery = Purchase::where('company_id', $companyId)
            ->with('product')
            ->orderBy('created_at', 'desc');

        if ($startDate) {
            $purchasesQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $purchasesQuery->whereDate('created_at', '<=', $endDate);
        }

        $purchaseHistory = $purchasesQuery->get();

        $paymentCount = $paymentHistory->count();
        $totalPayments = $paymentHistory->sum('amount');
        $totalPurchases = $purchaseHistory->sum('amount');
        $netBalance = $totalPurchases - $totalPayments;

        $allTransactions = collect();
        
        foreach ($purchaseHistory as $purchase) {
            $allTransactions->push([
                'date' => $purchase->created_at,
                'type' => 'purchase',
                'description' => 'Purchase - ' . ($purchase->product->name ?? 'N/A') . ' (Qty: ' . $purchase->quantity . ')',
                'debit' => $purchase->amount,
                'credit' => 0,
                'data' => $purchase,
            ]);
        }

        foreach ($paymentHistory as $payment) {
            $allTransactions->push([
                'date' => $payment->created_at,
                'type' => 'payment',
                'description' => $payment->description ?? 'Payment to Company',
                'debit' => 0,
                'credit' => $payment->amount,
                'data' => $payment,
            ]);
        }

        $allTransactions = $allTransactions->sortByDesc(function ($item) {
            return $item['date']->format('Y-m-d H:i:s');
        })->values();

        $pdf = Pdf::loadView('admin.ledgers.company-pdf', compact(
            'selectedCompany',
            'paymentCount',
            'totalPayments',
            'totalPurchases',
            'netBalance',
            'allTransactions',
            'startDate',
            'endDate'
        ));

        $filename = 'Company_Ledger_' . str_replace(' ', '_', $selectedCompany->name) . '_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
