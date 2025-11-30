@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-warning shadow-warning border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Edit Purchase</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('purchases.update', $purchase) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <!-- Company -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <select class="form-control @error('company_id') is-invalid @enderror" 
                                                name="company_id" required>
                                            <option value="">Select Company</option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ old('company_id', $purchase->company_id) == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('company_id')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Product -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <select class="form-control @error('product_id') is-invalid @enderror" 
                                                name="product_id" required>
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ old('product_id', $purchase->product_id) == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }} (ID: {{ $product->id }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('product_id')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Quantity -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <input type="number" min="1" step="1" 
                                               class="form-control @error('quantity') is-invalid @enderror" 
                                               name="quantity" value="{{ old('quantity', $purchase->quantity) }}" required>
                                    </div>
                                    @error('quantity')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Amount -->
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Amount <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <span class="input-group-text">Rs</span>
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control @error('amount') is-invalid @enderror" 
                                               name="amount" value="{{ old('amount', $purchase->amount) }}" required>
                                    </div>
                                    @error('amount')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <div class="input-group input-group-outline">
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              name="description" rows="4" placeholder="Enter purchase description">{{ old('description', $purchase->description) }}</textarea>
                                </div>
                                @error('description')
                                    <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Purchase Info -->
                            <div class="mb-3">
                                <div class="card bg-gradient-light">
                                    <div class="card-body">
                                        <h6 class="text-dark">Purchase Information</h6>
                                        <div class="row text-sm">
                                            <div class="col-md-6">
                                                <strong>Created:</strong> {{ $purchase->created_at->format('M d, Y H:i') }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Last Updated:</strong> {{ $purchase->updated_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                                    <i class="material-icons text-sm me-2">arrow_back</i>Cancel
                                </a>
                                <button type="submit" class="btn bg-gradient-warning">
                                    <i class="material-icons text-sm me-2">save</i>Update Purchase
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

