@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-warning shadow-warning border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Edit Company: {{ $company->name }}</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <form action="{{ route('companies.update', $company) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <!-- Company Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-outline">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name', $company->name) }}" required>
                                    </div>
                                    @error('name')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <div class="input-group input-group-outline">
                                        <input type="text" class="form-control @error('phone_no') is-invalid @enderror" 
                                               name="phone_no" value="{{ old('phone_no', $company->phone_no) }}" placeholder="e.g., +1234567890">
                                    </div>
                                    @error('phone_no')
                                        <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <div class="input-group input-group-outline">
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              name="address" rows="4" placeholder="Enter company address">{{ old('address', $company->address) }}</textarea>
                                </div>
                                @error('address')
                                    <div class="text-danger text-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company Info -->
                            <div class="mb-3">
                                <div class="card bg-gradient-light">
                                    <div class="card-body">
                                        <h6 class="text-dark">Company Information</h6>
                                        <div class="row text-sm">
                                            <div class="col-md-6">
                                                <strong>Created:</strong> {{ $company->created_at->format('M d, Y H:i') }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Last Updated:</strong> {{ $company->updated_at->format('M d, Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                                    <i class="material-icons text-sm me-2">arrow_back</i>Cancel
                                </a>
                                <button type="submit" class="btn bg-gradient-warning">
                                    <i class="material-icons text-sm me-2">save</i>Update Company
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

