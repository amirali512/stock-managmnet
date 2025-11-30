<?php

namespace App\Http\Controllers;

use App\Models\CustomerPayment;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CustomerPayment::query()->with('customer');

        // Filter by customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        // Filter by start date
        if ($request->filled('start_date')) {
            $query->whereDate('payment_date', '>=', $request->input('start_date'));
        }

        // Filter by end date
        if ($request->filled('end_date')) {
            $query->whereDate('payment_date', '<=', $request->input('end_date'));
        }

        $payments = $query->orderByDesc('payment_date')->orderByDesc('id')->paginate(10)->withQueryString();
        $customers = Customer::orderBy('name')->get();

        return view('admin.customer-payments.index', compact('payments', 'customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        return view('admin.customer-payments.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        CustomerPayment::create($request->all());

        return redirect()->route('customer-payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerPayment $customerPayment)
    {
        $customerPayment->load('customer');
        
        // Calculate customer balance
        $totalSales = Sale::where('customer_id', $customerPayment->customer_id)->sum('amount');
        $totalPayments = CustomerPayment::where('customer_id', $customerPayment->customer_id)->sum('amount');
        $remainingBalance = $totalSales - $totalPayments;

        return view('admin.customer-payments.show', compact('customerPayment', 'totalSales', 'totalPayments', 'remainingBalance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerPayment $customerPayment)
    {
        $customers = Customer::orderBy('name')->get();
        
        // Calculate customer balance for display
        $customer = $customerPayment->customer;
        $totalSales = Sale::where('customer_id', $customer->id)->sum('amount');
        $totalPayments = CustomerPayment::where('customer_id', $customer->id)->sum('amount');
        $remainingBalance = $totalSales - $totalPayments;

        return view('admin.customer-payments.edit', compact('customerPayment', 'customers', 'totalSales', 'totalPayments', 'remainingBalance'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CustomerPayment $customerPayment)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $customerPayment->update($request->all());

        return redirect()->route('customer-payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerPayment $customerPayment)
    {
        $customerPayment->delete();

        return redirect()->route('customer-payments.index')
            ->with('success', 'Payment deleted successfully.');
    }

    /**
     * Get customer balance information via AJAX.
     */
    public function getCustomerBalance(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $customerId = $request->input('customer_id');
        
        // Get total sales for customer
        $totalSales = Sale::where('customer_id', $customerId)->sum('amount');
        
        // Get total payments for customer
        $totalPayments = CustomerPayment::where('customer_id', $customerId)->sum('amount');
        
        // Calculate remaining balance
        $remainingBalance = $totalSales - $totalPayments;

        return response()->json([
            'total_sales' => number_format($totalSales, 2),
            'total_payments' => number_format($totalPayments, 2),
            'remaining_balance' => number_format($remainingBalance, 2),
        ]);
    }
}
