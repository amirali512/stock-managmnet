@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Payment Details</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <!-- Payment Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-2">Payment Information</h6>
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Customer:</span>
                                    <span class="ms-2">{{ $customerPayment->customer->name }}</span>
                                    <small class="text-muted d-block ms-4">{{ $customerPayment->customer->number }}</small>
                                    @if($customerPayment->customer->address)
                                        <small class="text-muted d-block ms-4">{{ $customerPayment->customer->address }}</small>
                                    @endif
                                </div>
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Amount:</span>
                                    <span class="ms-2 text-success fw-bold">{{ $customerPayment->formatted_amount }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Payment Date:</span>
                                    <span class="ms-2">{{ $customerPayment->payment_date->format('F d, Y') }}</span>
                                </div>
                                @if($customerPayment->description)
                                    <div class="mb-2">
                                        <span class="text-xs font-weight-bold">Description:</span>
                                        <p class="ms-2 mb-0">{{ $customerPayment->description }}</p>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Recorded:</span>
                                    <span class="ms-2">{{ $customerPayment->created_at->format('F d, Y h:i A') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-2">Customer Balance Summary</h6>
                                <div class="card bg-gradient-light">
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-6">
                                                <span class="text-xs font-weight-bold">Total Sales:</span>
                                            </div>
                                            <div class="col-6 text-end">
                                                <span class="text-dark fw-bold">Rs {{ number_format($totalSales, 2) }}</span>
                                            </div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-6">
                                                <span class="text-xs font-weight-bold">Total Payments:</span>
                                            </div>
                                            <div class="col-6 text-end">
                                                <span class="text-dark fw-bold">Rs {{ number_format($totalPayments, 2) }}</span>
                                            </div>
                                        </div>
                                        <hr class="my-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <span class="text-xs font-weight-bold">Remaining Balance:</span>
                                            </div>
                                            <div class="col-6 text-end">
                                                <span class="fw-bold {{ $remainingBalance > 0 ? 'text-danger' : ($remainingBalance < 0 ? 'text-success' : 'text-dark') }}">
                                                    Rs {{ number_format($remainingBalance, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('customer-payments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                            <a href="{{ route('customer-payments.edit', $customerPayment) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Payment
                            </a>
                            <form action="{{ route('customer-payments.destroy', $customerPayment) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this payment?')">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

