@extends('layouts.material')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Expense Details</h6>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="px-3">
                        <!-- Expense Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-uppercase text-body text-xs font-weight-bolder mb-2">Expense Information</h6>
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Date:</span>
                                    <span class="ms-2">{{ $expense->expense_date->format('F d, Y') }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Amount:</span>
                                    <span class="ms-2 text-danger fw-bold">{{ $expense->formatted_amount }}</span>
                                </div>
                                @if($expense->description)
                                    <div class="mb-2">
                                        <span class="text-xs font-weight-bold">Description:</span>
                                        <p class="ms-2 mb-0">{{ $expense->description }}</p>
                                    </div>
                                @endif
                                <div class="mb-2">
                                    <span class="text-xs font-weight-bold">Recorded:</span>
                                    <span class="ms-2">{{ $expense->created_at->format('F d, Y h:i A') }}</span>
                                </div>
                                @if($expense->updated_at != $expense->created_at)
                                    <div class="mb-2">
                                        <span class="text-xs font-weight-bold">Last Updated:</span>
                                        <span class="ms-2">{{ $expense->updated_at->format('F d, Y h:i A') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Expense
                            </a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this expense?')">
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

