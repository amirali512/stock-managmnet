@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-success shadow-success border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Create New Product</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('products.store') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                <!-- Product Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name') }}" required>
                                    </div>
                                    @error('name')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Unit -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Unit <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <select class="form-control @error('unit') is-invalid @enderror" 
                                                name="unit" required>
                                            <option value="">Select Unit</option>
                                            <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>kg</option>
                                            <option value="bag" {{ old('unit') == 'bag' ? 'selected' : '' }}>bag</option>
                                            <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>box</option>
                                        </select>
                                    </div>
                                    @error('unit')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <!-- Stock Quantity -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <input type="number" min="0" 
                                               class="form-control @error('stock_quantity') is-invalid @enderror" 
                                               name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required>
                                    </div>
                                    @error('stock_quantity')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Price -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <span class="input-group-text">Rs</span>
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               name="price" value="{{ old('price') }}" required>
                                    </div>
                                    @error('price')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <div class="input-group input-group-outline">
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              name="description" rows="4" placeholder="Enter product description">{{ old('description') }}</textarea>
                                </div>
                                @error('description')
                                    <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                    <i class="material-icons text-sm me-2">arrow_back</i>Cancel
                                </a>
                                <button type="submit" class="btn bg-gradient-success">
                                    <i class="material-icons text-sm me-2">save</i>Create Product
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
