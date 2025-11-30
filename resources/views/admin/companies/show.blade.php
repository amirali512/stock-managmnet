@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Company Details: {{ $company->name }}</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <div class="row">
                            <!-- Company Information -->
                            <div class="col-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $company->name }}</h5>
                                        
                                        <div class="row mt-4">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Company Name</h6>
                                                <p class="text-dark">{{ $company->name }}</p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Phone Number</h6>
                                                <p class="text-dark">{{ $company->phone_no ?? 'N/A' }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <h6 class="text-primary">Address</h6>
                                                <p class="text-dark">{{ $company->address ?? 'N/A' }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Created</h6>
                                                <p class="text-dark">{{ $company->created_at->format('M d, Y H:i') }}</p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Last Updated</h6>
                                                <p class="text-dark">{{ $company->updated_at->format('M d, Y H:i') }}</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Company ID</h6>
                                                <p class="text-dark">#{{ $company->id }}</p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <h6 class="text-primary">Created</h6>
                                                <p class="text-dark">{{ $company->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mb-4">
                            <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                                <i class="material-icons text-sm me-2">arrow_back</i>Back to Companies
                            </a>
                            <a href="{{ route('companies.edit', $company) }}" class="btn bg-gradient-warning">
                                <i class="material-icons text-sm me-2">edit</i>Edit Company
                            </a>
                            <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn bg-gradient-danger" 
                                        onclick="return confirm('Are you sure you want to delete this company? This action cannot be undone.')">
                                    <i class="material-icons text-sm me-2">delete</i>Delete Company
                                </button>
                            </form>
                        </div>

                        <!-- Additional Information -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Company Statistics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <div class="border-end">
                                                    <h4 class="text-info">{{ $company->created_at->format('M d, Y') }}</h4>
                                                    <p class="text-secondary mb-0">Date Created</p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="border-end">
                                                    <h4 class="text-primary">{{ $company->updated_at->diffForHumans() }}</h4>
                                                    <p class="text-secondary mb-0">Last Updated</p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <h4 class="text-success">#{{ $company->id }}</h4>
                                                <p class="text-secondary mb-0">Company ID</p>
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




