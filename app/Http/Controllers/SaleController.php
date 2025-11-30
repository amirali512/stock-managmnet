<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::query()->with(['saleItems.product', 'customer', 'user', 'product']);

        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->input('end_date'));
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        if ($request->filled('min_amount')) {
            $query->where('amount', '>=', (float)$request->input('min_amount'));
        }

        if ($request->filled('max_amount')) {
            $query->where('amount', '<=', (float)$request->input('max_amount'));
        }

        // For totals, clone the filtered query before pagination
        $totalsQuery = (clone $query);
        $totalRecords = $totalsQuery->count();
        $totalAmount = (clone $query)->sum('amount');

        $sales = $query->orderByDesc('sale_date')->orderByDesc('id')->paginate(10)->withQueryString();
        $customers = Customer::orderBy('name')->get();

        return view('admin.sales.index', compact('sales', 'customers', 'totalRecords', 'totalAmount'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        $currentUser = Auth::user();
        return view('admin.sales.create', compact('products', 'customers', 'currentUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required|in:cash,online',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.freight' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $customer = Customer::findOrFail($validated['customer_id']);
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
            
            $totalFreight = 0;
            $totalAmount = 0;
            $saleItems = [];

            // Process each item
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                
                // Check stock
                if ($itemData['quantity'] > $product->stock_quantity) {
                    DB::rollBack();
                    return back()
                        ->withErrors(['items' => "Quantity for {$product->name} cannot be greater than available stock ({$product->stock_quantity})."])
                        ->withInput();
                }

                $quantity = $itemData['quantity'];
                $price = $product->price; // Use product price, not submitted price
                $freight = $itemData['freight'] ?? 0;
                $subtotal = ($price * $quantity) + $freight;

                $totalFreight += $freight;
                $totalAmount += $subtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'freight' => $freight,
                    'subtotal' => $subtotal,
                ];

                // Decrease stock
                $product->decrement('stock_quantity', $quantity);
            }

            // Create sale
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $validated['customer_id'],
                'customer_name' => $customer->name,
                'phone_number' => $customer->number,
                'sale_date' => $validated['sale_date'],
                'payment_method' => $validated['payment_method'],
                'amount' => $totalAmount,
                'freight' => $totalFreight,
                'user_id' => Auth::id(),
            ]);

            // Create sale items
            foreach ($saleItems as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);
            }

            DB::commit();

            return redirect()->route('sales.invoice', $sale->id)
                ->with('success', 'Sale recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'An error occurred while processing the sale: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Sale $sale)
    {
        $sale->load(['saleItems.product', 'customer']);
        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        return view('admin.sales.edit', compact('sale', 'products', 'customers'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required|in:cash,online',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.freight' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Restore stock from old sale items
            foreach ($sale->saleItems as $oldItem) {
                $oldItem->product->increment('stock_quantity', $oldItem->quantity);
            }

            // Delete old sale items
            $sale->saleItems()->delete();

            $customer = Customer::findOrFail($validated['customer_id']);
            $totalFreight = 0;
            $totalAmount = 0;
            $saleItems = [];

            // Process each item
            foreach ($validated['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                
                // Check stock
                if ($itemData['quantity'] > $product->stock_quantity) {
                    DB::rollBack();
                    return back()
                        ->withErrors(['items' => "Quantity for {$product->name} cannot be greater than available stock ({$product->stock_quantity})."])
                        ->withInput();
                }

                $quantity = $itemData['quantity'];
                $price = $product->price;
                $freight = $itemData['freight'] ?? 0;
                $subtotal = ($price * $quantity) + $freight;

                $totalFreight += $freight;
                $totalAmount += $subtotal;

                $saleItems[] = [
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'freight' => $freight,
                    'subtotal' => $subtotal,
                ];

                // Decrease stock
                $product->decrement('stock_quantity', $quantity);
            }

            // Update sale
            $sale->update([
                'customer_id' => $validated['customer_id'],
                'customer_name' => $customer->name,
                'phone_number' => $customer->number,
                'sale_date' => $validated['sale_date'],
                'payment_method' => $validated['payment_method'],
                'amount' => $totalAmount,
                'freight' => $totalFreight,
            ]);

            // Create new sale items
            foreach ($saleItems as $item) {
                SaleItem::create($item);
            }

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'An error occurred while updating the sale: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            // Restore stock from sale items
            foreach ($sale->saleItems as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            // Delete sale items
            $sale->saleItems()->delete();

            // Delete sale
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'An error occurred while deleting the sale: ' . $e->getMessage()]);
        }
    }

    public function invoice(Sale $sale)
    {
        $sale->load(['saleItems.product', 'customer', 'user']);
        return view('admin.sales.invoice', compact('sale'));
    }
}
