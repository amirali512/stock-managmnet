<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerLedgerController extends Controller
{
    /**
     * Display customer ledger with filters.
     */
    public function index(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomer = null;
        $openBalance = 0;
        $closeBalance = 0;
        $paymentHistory = [];
        $salesHistory = [];
        $allTransactions = collect();
        $allCustomersData = collect();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $showAllCustomers = !$request->filled('customer_id') || $request->input('customer_id') === '' || $request->input('customer_id') === null;

        if ($showAllCustomers) {
            // Show all customers
            foreach ($customers as $customer) {
                $customerId = $customer->id;
                $customerOpenBalance = 0;
                $customerCloseBalance = 0;
                $customerTransactions = collect();

                // Calculate balances for this customer
                if ($startDate || $endDate) {
                    $salesQuery = Sale::where('customer_id', $customerId);
                    if ($endDate) {
                        $salesQuery->whereDate('sale_date', '<=', $endDate);
                    }
                    $totalSales = $salesQuery->sum('amount');
                    
                    $paymentsQuery = CustomerPayment::where('customer_id', $customerId);
                    if ($endDate) {
                        $paymentsQuery->whereDate('payment_date', '<=', $endDate);
                    }
                    $totalPayments = $paymentsQuery->sum('amount');
                    
                    $customerCloseBalance = $totalSales - $totalPayments;
                    
                    if ($startDate) {
                        $salesBefore = Sale::where('customer_id', $customerId)
                            ->whereDate('sale_date', '<', $startDate)
                            ->sum('amount');
                        
                        $paymentsBefore = CustomerPayment::where('customer_id', $customerId)
                            ->whereDate('payment_date', '<', $startDate)
                            ->sum('amount');
                        
                        $customerOpenBalance = $salesBefore - $paymentsBefore;
                    }
                } else {
                    $totalSales = Sale::where('customer_id', $customerId)->sum('amount');
                    $totalPayments = CustomerPayment::where('customer_id', $customerId)->sum('amount');
                    $customerCloseBalance = $totalSales - $totalPayments;
                }

                // Get transactions for this customer
                $salesQuery = Sale::where('customer_id', $customerId)
                    ->with('saleItems.product')
                    ->orderBy('sale_date', 'desc')
                    ->orderBy('id', 'desc');

                if ($startDate) {
                    $salesQuery->whereDate('sale_date', '>=', $startDate);
                }
                if ($endDate) {
                    $salesQuery->whereDate('sale_date', '<=', $endDate);
                }

                $customerSalesHistory = $salesQuery->get();

                $paymentsQuery = CustomerPayment::where('customer_id', $customerId)
                    ->orderBy('payment_date', 'desc')
                    ->orderBy('id', 'desc');

                if ($startDate) {
                    $paymentsQuery->whereDate('payment_date', '>=', $startDate);
                }
                if ($endDate) {
                    $paymentsQuery->whereDate('payment_date', '<=', $endDate);
                }

                $customerPaymentHistory = $paymentsQuery->get();

                foreach ($customerSalesHistory as $sale) {
                    $customerTransactions->push([
                        'date' => $sale->sale_date,
                        'type' => 'sale',
                        'description' => 'Sale - Invoice #' . $sale->invoice_number,
                        'debit' => $sale->amount,
                        'credit' => 0,
                        'data' => $sale,
                    ]);
                }

                foreach ($customerPaymentHistory as $payment) {
                    $customerTransactions->push([
                        'date' => $payment->payment_date,
                        'type' => 'payment',
                        'description' => $payment->description ?? 'Customer Payment',
                        'debit' => 0,
                        'credit' => $payment->amount,
                        'data' => $payment,
                    ]);
                }

                $customerTransactions = $customerTransactions->sortByDesc(function ($item) {
                    return $item['date']->format('Y-m-d') . '-' . $item['type'];
                })->values();

                // Only include customers with transactions or non-zero balance
                if ($customerTransactions->count() > 0 || $customerCloseBalance != 0) {
                    $allCustomersData->push([
                        'customer' => $customer,
                        'openBalance' => $customerOpenBalance,
                        'closeBalance' => $customerCloseBalance,
                        'transactions' => $customerTransactions,
                        'totalSales' => $customerTransactions->sum('debit'),
                        'totalPayments' => $customerTransactions->sum('credit'),
                    ]);
                }
            }
        } elseif ($request->filled('customer_id')) {
            $selectedCustomer = Customer::findOrFail($request->input('customer_id'));
            $customerId = $selectedCustomer->id;

            // Calculate balances
            if ($startDate || $endDate) {
                // Get sales up to end date (or all if no end date)
                $salesQuery = Sale::where('customer_id', $customerId);
                if ($endDate) {
                    $salesQuery->whereDate('sale_date', '<=', $endDate);
                }
                $totalSales = $salesQuery->sum('amount');
                
                // Get payments up to end date (or all if no end date)
                $paymentsQuery = CustomerPayment::where('customer_id', $customerId);
                if ($endDate) {
                    $paymentsQuery->whereDate('payment_date', '<=', $endDate);
                }
                $totalPayments = $paymentsQuery->sum('amount');
                
                // Close balance at end of period
                $closeBalance = $totalSales - $totalPayments;
                
                // Get sales before start date (for open balance calculation)
                if ($startDate) {
                    $salesBefore = Sale::where('customer_id', $customerId)
                        ->whereDate('sale_date', '<', $startDate)
                        ->sum('amount');
                    
                    $paymentsBefore = CustomerPayment::where('customer_id', $customerId)
                        ->whereDate('payment_date', '<', $startDate)
                        ->sum('amount');
                    
                    $openBalance = $salesBefore - $paymentsBefore;
                } else {
                    // If no start date but end date provided, open balance is 0
                    $openBalance = 0;
                }
            } else {
                // No date filter - show all time
                $totalSales = Sale::where('customer_id', $customerId)->sum('amount');
                $totalPayments = CustomerPayment::where('customer_id', $customerId)->sum('amount');
                $closeBalance = $totalSales - $totalPayments;
                $openBalance = 0; // Starting from beginning
            }

            // Get sales history within date range (if provided)
            $salesQuery = Sale::where('customer_id', $customerId)
                ->with('saleItems.product')
                ->orderBy('sale_date', 'desc')
                ->orderBy('id', 'desc');

            if ($startDate) {
                $salesQuery->whereDate('sale_date', '>=', $startDate);
            }
            if ($endDate) {
                $salesQuery->whereDate('sale_date', '<=', $endDate);
            }

            $salesHistory = $salesQuery->get();

            // Get payment history within date range (if provided)
            $paymentsQuery = CustomerPayment::where('customer_id', $customerId)
                ->orderBy('payment_date', 'desc')
                ->orderBy('id', 'desc');

            if ($startDate) {
                $paymentsQuery->whereDate('payment_date', '>=', $startDate);
            }
            if ($endDate) {
                $paymentsQuery->whereDate('payment_date', '<=', $endDate);
            }

            $paymentHistory = $paymentsQuery->get();

            // Merge and sort by date
            $allTransactions = collect();
            
            foreach ($salesHistory as $sale) {
                $allTransactions->push([
                    'date' => $sale->sale_date,
                    'type' => 'sale',
                    'description' => 'Sale - Invoice #' . $sale->invoice_number,
                    'debit' => $sale->amount,
                    'credit' => 0,
                    'data' => $sale,
                ]);
            }

            foreach ($paymentHistory as $payment) {
                $allTransactions->push([
                    'date' => $payment->payment_date,
                    'type' => 'payment',
                    'description' => $payment->description ?? 'Customer Payment',
                    'debit' => 0,
                    'credit' => $payment->amount,
                    'data' => $payment,
                ]);
            }

            // Sort by date descending
            $allTransactions = $allTransactions->sortByDesc(function ($item) {
                return $item['date']->format('Y-m-d') . '-' . $item['type'];
            })->values();
        }

        return view('admin.ledgers.customer', compact(
            'customers',
            'selectedCustomer',
            'openBalance',
            'closeBalance',
            'paymentHistory',
            'salesHistory',
            'allTransactions',
            'allCustomersData',
            'showAllCustomers'
        ));
    }

    /**
     * Generate PDF for customer ledger.
     */
    public function pdf(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomer = null;
        $openBalance = 0;
        $closeBalance = 0;
        $paymentHistory = [];
        $salesHistory = [];
        $allTransactions = collect();
        $allCustomersData = collect();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $showAllCustomers = !$request->filled('customer_id') || $request->input('customer_id') === '' || $request->input('customer_id') === null;

        if ($showAllCustomers) {
            // Generate PDF for all customers
            foreach ($customers as $customer) {
                $customerId = $customer->id;
                $customerOpenBalance = 0;
                $customerCloseBalance = 0;
                $customerTransactions = collect();

                // Calculate balances for this customer
                if ($startDate || $endDate) {
                    $salesQuery = Sale::where('customer_id', $customerId);
                    if ($endDate) {
                        $salesQuery->whereDate('sale_date', '<=', $endDate);
                    }
                    $totalSales = $salesQuery->sum('amount');
                    
                    $paymentsQuery = CustomerPayment::where('customer_id', $customerId);
                    if ($endDate) {
                        $paymentsQuery->whereDate('payment_date', '<=', $endDate);
                    }
                    $totalPayments = $paymentsQuery->sum('amount');
                    
                    $customerCloseBalance = $totalSales - $totalPayments;
                    
                    if ($startDate) {
                        $salesBefore = Sale::where('customer_id', $customerId)
                            ->whereDate('sale_date', '<', $startDate)
                            ->sum('amount');
                        
                        $paymentsBefore = CustomerPayment::where('customer_id', $customerId)
                            ->whereDate('payment_date', '<', $startDate)
                            ->sum('amount');
                        
                        $customerOpenBalance = $salesBefore - $paymentsBefore;
                    }
                } else {
                    $totalSales = Sale::where('customer_id', $customerId)->sum('amount');
                    $totalPayments = CustomerPayment::where('customer_id', $customerId)->sum('amount');
                    $customerCloseBalance = $totalSales - $totalPayments;
                }

                // Get transactions for this customer
                $salesQuery = Sale::where('customer_id', $customerId)
                    ->with('saleItems.product')
                    ->orderBy('sale_date', 'desc')
                    ->orderBy('id', 'desc');

                if ($startDate) {
                    $salesQuery->whereDate('sale_date', '>=', $startDate);
                }
                if ($endDate) {
                    $salesQuery->whereDate('sale_date', '<=', $endDate);
                }

                $customerSalesHistory = $salesQuery->get();

                $paymentsQuery = CustomerPayment::where('customer_id', $customerId)
                    ->orderBy('payment_date', 'desc')
                    ->orderBy('id', 'desc');

                if ($startDate) {
                    $paymentsQuery->whereDate('payment_date', '>=', $startDate);
                }
                if ($endDate) {
                    $paymentsQuery->whereDate('payment_date', '<=', $endDate);
                }

                $customerPaymentHistory = $paymentsQuery->get();

                foreach ($customerSalesHistory as $sale) {
                    $customerTransactions->push([
                        'date' => $sale->sale_date,
                        'type' => 'sale',
                        'description' => 'Sale - Invoice #' . $sale->invoice_number,
                        'debit' => $sale->amount,
                        'credit' => 0,
                        'data' => $sale,
                    ]);
                }

                foreach ($customerPaymentHistory as $payment) {
                    $customerTransactions->push([
                        'date' => $payment->payment_date,
                        'type' => 'payment',
                        'description' => $payment->description ?? 'Customer Payment',
                        'debit' => 0,
                        'credit' => $payment->amount,
                        'data' => $payment,
                    ]);
                }

                $customerTransactions = $customerTransactions->sortByDesc(function ($item) {
                    return $item['date']->format('Y-m-d') . '-' . $item['type'];
                })->values();

                // Only include customers with transactions or non-zero balance
                if ($customerTransactions->count() > 0 || $customerCloseBalance != 0) {
                    $allCustomersData->push([
                        'customer' => $customer,
                        'openBalance' => $customerOpenBalance,
                        'closeBalance' => $customerCloseBalance,
                        'transactions' => $customerTransactions,
                        'totalSales' => $customerTransactions->sum('debit'),
                        'totalPayments' => $customerTransactions->sum('credit'),
                    ]);
                }
            }

            $pdf = Pdf::loadView('admin.ledgers.all-customers-pdf', compact(
                'allCustomersData',
                'startDate',
                'endDate'
            ));

            $filename = 'All_Customers_Ledger_' . now()->format('Y-m-d') . '.pdf';
            return $pdf->download($filename);
        }

        $selectedCustomer = Customer::findOrFail($request->input('customer_id'));
        $customerId = $selectedCustomer->id;

        // Calculate balances (same logic as index method)
        if ($startDate || $endDate) {
            $salesQuery = Sale::where('customer_id', $customerId);
            if ($endDate) {
                $salesQuery->whereDate('sale_date', '<=', $endDate);
            }
            $totalSales = $salesQuery->sum('amount');
            
            $paymentsQuery = CustomerPayment::where('customer_id', $customerId);
            if ($endDate) {
                $paymentsQuery->whereDate('payment_date', '<=', $endDate);
            }
            $totalPayments = $paymentsQuery->sum('amount');
            
            $closeBalance = $totalSales - $totalPayments;
            
            if ($startDate) {
                $salesBefore = Sale::where('customer_id', $customerId)
                    ->whereDate('sale_date', '<', $startDate)
                    ->sum('amount');
                
                $paymentsBefore = CustomerPayment::where('customer_id', $customerId)
                    ->whereDate('payment_date', '<', $startDate)
                    ->sum('amount');
                
                $openBalance = $salesBefore - $paymentsBefore;
            } else {
                $openBalance = 0;
            }
        } else {
            $totalSales = Sale::where('customer_id', $customerId)->sum('amount');
            $totalPayments = CustomerPayment::where('customer_id', $customerId)->sum('amount');
            $closeBalance = $totalSales - $totalPayments;
            $openBalance = 0;
        }

        // Get transactions
        $salesQuery = Sale::where('customer_id', $customerId)
            ->with('saleItems.product')
            ->orderBy('sale_date', 'desc')
            ->orderBy('id', 'desc');

        if ($startDate) {
            $salesQuery->whereDate('sale_date', '>=', $startDate);
        }
        if ($endDate) {
            $salesQuery->whereDate('sale_date', '<=', $endDate);
        }

        $salesHistory = $salesQuery->get();

        $paymentsQuery = CustomerPayment::where('customer_id', $customerId)
            ->orderBy('payment_date', 'desc')
            ->orderBy('id', 'desc');

        if ($startDate) {
            $paymentsQuery->whereDate('payment_date', '>=', $startDate);
        }
        if ($endDate) {
            $paymentsQuery->whereDate('payment_date', '<=', $endDate);
        }

        $paymentHistory = $paymentsQuery->get();

        $allTransactions = collect();
        
        foreach ($salesHistory as $sale) {
            $allTransactions->push([
                'date' => $sale->sale_date,
                'type' => 'sale',
                'description' => 'Sale - Invoice #' . $sale->invoice_number,
                'debit' => $sale->amount,
                'credit' => 0,
                'data' => $sale,
            ]);
        }

        foreach ($paymentHistory as $payment) {
            $allTransactions->push([
                'date' => $payment->payment_date,
                'type' => 'payment',
                'description' => $payment->description ?? 'Customer Payment',
                'debit' => 0,
                'credit' => $payment->amount,
                'data' => $payment,
            ]);
        }

        $allTransactions = $allTransactions->sortByDesc(function ($item) {
            return $item['date']->format('Y-m-d') . '-' . $item['type'];
        })->values();

        $pdf = Pdf::loadView('admin.ledgers.customer-pdf', compact(
            'selectedCustomer',
            'openBalance',
            'closeBalance',
            'allTransactions',
            'startDate',
            'endDate'
        ));

        $filename = 'Customer_Ledger_' . $selectedCustomer->name . '_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
