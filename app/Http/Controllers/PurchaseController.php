<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Purchase::query()->with(['company', 'product']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('company', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('product', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by company
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter by product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $purchases = $query->orderBy('created_at', 'desc')->paginate(10);
        $companies = Company::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('admin.purchases.index', compact('purchases', 'companies', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('admin.purchases.create', compact('companies', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Purchase::create([
            'company_id' => $request->company_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        $purchase->load('product');
        $companies = Company::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('admin.purchases.edit', compact('purchase', 'companies', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $purchase->update([
            'company_id' => $request->company_id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully.');
    }
}
