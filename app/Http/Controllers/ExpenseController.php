<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Expense::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%");
            });
        }

        // Filter by start date
        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->input('start_date'));
        }

        // Filter by end date
        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->input('end_date'));
        }

        // Filter by min amount
        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float)$request->input('min_amount'));
        }

        // Filter by max amount
        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float)$request->input('max_amount'));
        }

        // Get totals before pagination
        $totalsQuery = (clone $query);
        $totalExpenses = $totalsQuery->sum('amount');
        $totalCount = $totalsQuery->count();

        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.expenses.index', compact('expenses', 'totalExpenses', 'totalCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.expenses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        Expense::create($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        return view('admin.expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        $expense->update($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully.');
    }

    /**
     * Generate PDF for expenses.
     */
    public function pdf(Request $request)
    {
        $query = Expense::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->input('end_date'));
        }

        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float)$request->input('min_amount'));
        }

        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float)$request->input('max_amount'));
        }

        $totalsQuery = (clone $query);
        $totalExpenses = $totalsQuery->sum('amount');
        $totalCount = $totalsQuery->count();

        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->get();

        $pdf = Pdf::loadView('admin.expenses.pdf', compact(
            'expenses',
            'totalExpenses',
            'totalCount',
            'request'
        ));

        $filename = 'Expenses_Report_' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
