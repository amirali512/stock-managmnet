@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Product Details: {{ $product->name }}</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <div class="row">
                            <!-- Product Image -->
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 class="img-fluid rounded" 
                                                 style="max-height: 300px; width: 100%; object-fit: cover;" 
                                                 alt="{{ $product->name }}">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-gradient-light rounded" 
                                                 style="height: 300px;">
                                                <div class="text-center">
                                                    <i class="material-icons text-secondary" style="font-size: 4rem;">inventory_2</i>
                                                    <p class="text-secondary mt-2">No Image Available</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Product Information -->
                            <div class="col-md-8 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $product->name }}</h5>
                                        <p class="card-text text-secondary">{{ $product->description }}</p>
                                        
                                        <div class="row mt-4">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">SKU</h6>
                                                <p class="text-dark">{{ $product->sku }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Category</h6>
                                                <p class="text-dark">{{ $product->category ?? 'N/A' }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Price</h6>
                                                <p class="text-dark h5">{{ $product->formatted_price }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Stock Quantity</h6>
                                                <p class="text-dark h5 {{ $product->stock_quantity <= 10 ? 'text-danger' : '' }}">
                                                    {{ $product->stock_quantity }}
                                                    @if($product->stock_quantity <= 10)
                                                        <small class="text-danger">(Low Stock)</small>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Status</h6>
                                                @if($product->is_active)
                                                    <span class="badge bg-gradient-success">Active</span>
                                                @else
                                                    <span class="badge bg-gradient-secondary">Inactive</span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Created</h6>
                                                <p class="text-dark">{{ $product->created_at->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Last Updated</h6>
                                                <p class="text-dark">{{ $product->updated_at->format('M d, Y H:i') }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6 class="text-primary">Product ID</h6>
                                                <p class="text-dark">#{{ $product->id }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mb-4">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="material-icons text-sm me-2">arrow_back</i>Back to Products
                            </a>
                            @can('edit products')
                                <a href="{{ route('products.edit', $product) }}" class="btn bg-gradient-warning">
                                    <i class="material-icons text-sm me-2">edit</i>Edit Product
                                </a>
                            @endcan
                            @can('delete products')
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn bg-gradient-danger" 
                                            onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                        <i class="material-icons text-sm me-2">delete</i>Delete Product
                                    </button>
                                </form>
                            @endcan
                        </div>

                        <!-- Additional Information -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Product Statistics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3">
                                                <div class="border-end">
                                                    <h4 class="text-primary">{{ $product->formatted_price }}</h4>
                                                    <p class="text-secondary mb-0">Current Price</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="border-end">
                                                    <h4 class="text-{{ $product->stock_quantity > 50 ? 'success' : ($product->stock_quantity > 10 ? 'warning' : 'danger') }}">
                                                        {{ $product->stock_quantity }}
                                                    </h4>
                                                    <p class="text-secondary mb-0">Stock Level</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="border-end">
                                                    <h4 class="text-info">{{ $product->created_at->diffForHumans() }}</h4>
                                                    <p class="text-secondary mb-0">Created</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <h4 class="text-{{ $product->is_active ? 'success' : 'secondary' }}">
                                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                                </h4>
                                                <p class="text-secondary mb-0">Status</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




