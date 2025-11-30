@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Invoice #{{ $sale->invoice_number }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('sales.create') }}" class="btn btn-outline-secondary">New Sale</a>
                        <button class="btn btn-primary" onclick="window.print()">Print</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted">Customer</h6>
                            <p class="mb-1"><strong>{{ $sale->customer?->name ?? $sale->customer_name }}</strong></p>
                            @if($sale->customer?->number ?? $sale->phone_number)
                                <p class="mb-0">Phone: {{ $sale->customer?->number ?? $sale->phone_number }}</p>
                            @endif
                            @if($sale->customer?->address)
                                <p class="mb-0">Address: {{ $sale->customer->address }}</p>
                            @endif
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="text-uppercase text-muted">Sale Details</h6>
                            <p class="mb-1">Date: {{ $sale->sale_date->format('Y-m-d') }}</p>
                            <p class="mb-1">Sold By: {{ $sale->user?->name }}</p>
                            <p class="mb-0">Payment: {{ ucfirst($sale->payment_method) }}</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center mb-3">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Freight</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($sale->saleItems->count() > 0)
                                    @foreach($sale->saleItems as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-center">{{ strtoupper($item->product->unit ?? 'kg') }}</td>
                                            <td class="text-end">Rs {{ number_format($item->price, 2) }}</td>
                                            <td class="text-end">Rs {{ number_format($item->freight, 2) }}</td>
                                            <td class="text-end">Rs {{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    {{-- Fallback for old sales without sale_items --}}
                                    <tr>
                                        <td>{{ $sale->product?->name ?? ('#'.$sale->product_id) }}</td>
                                        <td class="text-center">{{ $sale->quantity }}</td>
                                        <td class="text-center">{{ strtoupper($sale->product->unit ?? 'kg') }}</td>
                                        <td class="text-end">Rs {{ number_format($sale->product?->price ?? 0, 2) }}</td>
                                        <td class="text-end">Rs {{ number_format($sale->freight ?? 0, 2) }}</td>
                                        <td class="text-end">Rs {{ number_format(($sale->product?->price ?? 0) * ($sale->quantity ?? 1) + ($sale->freight ?? 0), 2) }}</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                @if($sale->freight > 0)
                                <tr>
                                    <th colspan="5" class="text-end">Total Freight</th>
                                    <th class="text-end">Rs {{ number_format($sale->freight, 2) }}</th>
                                </tr>
                                @endif
                                @if(!is_null($sale->other_amount) && $sale->other_amount > 0)
                                <tr>
                                    <th colspan="5" class="text-end">Other Amount</th>
                                    <th class="text-end">Rs {{ number_format($sale->other_amount, 2) }}</th>
                                </tr>
                                @endif
                                <tr>
                                    <th colspan="5" class="text-end">Total Bill</th>
                                    <th class="text-end">Rs {{ number_format($sale->amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <p class="text-muted mb-0">Thank you for your business.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
