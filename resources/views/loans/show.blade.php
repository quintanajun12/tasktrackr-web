@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Loan Details</h5>
            <span class="badge bg-secondary">{{ $loan->status }}</span>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Student</dt>
                <dd class="col-sm-8">{{ $student->name }}</dd>

                <dt class="col-sm-4">Loan Amount</dt>
                <dd class="col-sm-8">₱{{ number_format($loan->loan_amount, 2) }}</dd>

                <dt class="col-sm-4">Loan Type</dt>
                <dd class="col-sm-8">{{ $loan->loan_type }}</dd>

                <dt class="col-sm-4">Total Paid</dt>
                <dd class="col-sm-8">₱{{ number_format($loan->total_paid, 2) }}</dd>

                <dt class="col-sm-4">Remaining Balance</dt>
                <dd class="col-sm-8">
                    ₱{{ number_format($loan->remaining_balance, 2) }}
                    @if($loan->is_fully_paid)
                        <span class="badge bg-success">Fully Paid</span>
                    @else
                        <span class="badge bg-warning">Balance Remaining</span>
                    @endif
                </dd>

                <dt class="col-sm-4">Created</dt>
                <dd class="col-sm-8">{{ $loan->created_at->format('M d, Y') }}</dd>
            </dl>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between">
            <a href="{{ route('students.loans.index', $student) }}" class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('loans.payments.index', $loan) }}" class="btn btn-success">
                <i class="bi bi-credit-card"></i> View Payments
            </a>
        </div>
    </div>
</div>
@endsection
