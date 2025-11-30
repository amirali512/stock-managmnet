<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SaleItem;
use App\Models\Purchase;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        // Middleware will be applied in routes file
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,bag',
            'stock_quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,bag',
            'stock_quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Display product ledger with sales and purchases.
     */
    public function ledger(Request $request)
    {
        $products = Product::orderBy('name')->get();
        $selectedProduct = null;
        $salesRecords = collect();
        $purchaseRecords = collect();
        $allRecords = collect();
        $allProductsData = collect();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $showAllProducts = !$request->filled('product_id') || $request->input('product_id') === '' || $request->input('product_id') === null;

        if ($showAllProducts) {
            // Show all products
            foreach ($products as $product) {
                $productId = $product->id;
                $productSalesRecords = collect();
                $productPurchaseRecords = collect();

                // Get sales records for this product
                $saleItemsQuery = SaleItem::where('product_id', $productId)
                    ->with(['sale.customer', 'product']);

                if ($startDate || $endDate) {
                    $saleItemsQuery->whereHas('sale', function($query) use ($startDate, $endDate) {
                        if ($startDate) {
                            $query->whereDate('sale_date', '>=', $startDate);
                        }
                        if ($endDate) {
                            $query->whereDate('sale_date', '<=', $endDate);
                        }
                    });
                }

                $saleItems = $saleItemsQuery->get();

                foreach ($saleItems as $item) {
                    $sale = $item->sale;
                    if ($sale) {
                        $productSalesRecords->push([
                            'date' => $sale->sale_date,
                            'invoice_number' => $sale->invoice_number,
                            'customer_name' => $sale->customer_name ?? ($sale->customer->name ?? 'N/A'),
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                            'freight' => $item->freight,
                            'subtotal' => $item->subtotal,
                            'sale' => $sale,
                        ]);
                    }
                }

                // Get purchase records for this product
                $purchasesQuery = Purchase::where('product_id', $productId)
                    ->with(['company', 'product']);

                if ($startDate) {
                    $purchasesQuery->whereDate('created_at', '>=', $startDate);
                }
                if ($endDate) {
                    $purchasesQuery->whereDate('created_at', '<=', $endDate);
                }

                $purchases = $purchasesQuery->get();

                foreach ($purchases as $purchase) {
                    $productPurchaseRecords->push([
                        'date' => $purchase->created_at,
                        'company_name' => $purchase->company->name ?? 'N/A',
                        'quantity' => $purchase->quantity,
                        'amount' => $purchase->amount,
                        'description' => $purchase->description,
                        'purchase' => $purchase,
                    ]);
                }

                // Only include products with transactions
                if ($productSalesRecords->count() > 0 || $productPurchaseRecords->count() > 0) {
                    $allProductsData->push([
                        'product' => $product,
                        'salesRecords' => $productSalesRecords,
                        'purchaseRecords' => $productPurchaseRecords,
                        'totalSalesQty' => $productSalesRecords->sum('quantity'),
                        'totalSalesAmount' => $productSalesRecords->sum('subtotal'),
                        'totalPurchaseQty' => $productPurchaseRecords->sum('quantity'),
                        'totalPurchaseAmount' => $productPurchaseRecords->sum('amount'),
                        'netQty' => $productPurchaseRecords->sum('quantity') - $productSalesRecords->sum('quantity'),
                        'netAmount' => $productPurchaseRecords->sum('amount') - $productSalesRecords->sum('subtotal'),
                    ]);
                }
            }
        } elseif ($request->filled('product_id')) {
            $selectedProduct = Product::findOrFail($request->input('product_id'));
            $productId = $selectedProduct->id;

            // Get sales records (from SaleItems)
            $saleItemsQuery = SaleItem::where('product_id', $productId)
                ->with(['sale.customer', 'product']);

            // Apply date filters through the sale relationship
            if ($startDate || $endDate) {
                $saleItemsQuery->whereHas('sale', function($query) use ($startDate, $endDate) {
                    if ($startDate) {
                        $query->whereDate('sale_date', '>=', $startDate);
                    }
                    if ($endDate) {
                        $query->whereDate('sale_date', '<=', $endDate);
                    }
                });
            }

            $saleItems = $saleItemsQuery->get();

            // Format sales records
            foreach ($saleItems as $item) {
                $sale = $item->sale;
                if ($sale) {
                    $salesRecords->push([
                        'date' => $sale->sale_date,
                        'invoice_number' => $sale->invoice_number,
                        'customer_name' => $sale->customer_name ?? ($sale->customer->name ?? 'N/A'),
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'freight' => $item->freight,
                        'subtotal' => $item->subtotal,
                        'sale' => $sale,
                    ]);
                }
            }

            // Sort sales records by date
            $salesRecords = $salesRecords->sortByDesc(function ($record) {
                return $record['date']->format('Y-m-d');
            })->values();

            // Get purchase records
            $purchasesQuery = Purchase::where('product_id', $productId)
                ->with(['company', 'product'])
                ->orderBy('created_at', 'desc');

            if ($startDate) {
                $purchasesQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $purchasesQuery->whereDate('created_at', '<=', $endDate);
            }

            $purchases = $purchasesQuery->get();

            // Format purchase records
            foreach ($purchases as $purchase) {
                $purchaseRecords->push([
                    'date' => $purchase->created_at,
                    'company_name' => $purchase->company->name ?? 'N/A',
                    'quantity' => $purchase->quantity,
                    'amount' => $purchase->amount,
                    'description' => $purchase->description,
                    'purchase' => $purchase,
                ]);
            }

            // Merge and sort all records by date
            $allRecords = collect();
            foreach ($salesRecords as $record) {
                $allRecords->push([
                    'date' => $record['date'],
                    'type' => 'sale',
                    'data' => $record,
                ]);
            }
            foreach ($purchaseRecords as $record) {
                $allRecords->push([
                    'date' => $record['date'],
                    'type' => 'purchase',
                    'data' => $record,
                ]);
            }

            $allRecords = $allRecords->sortByDesc(function ($item) {
                return $item['date']->format('Y-m-d H:i:s');
            })->values();
        }

        return view('admin.products.ledger', compact(
            'products',
            'selectedProduct',
            'salesRecords',
            'purchaseRecords',
            'allRecords',
            'allProductsData',
            'showAllProducts',
            'startDate',
            'endDate'
        ));
    }
}
