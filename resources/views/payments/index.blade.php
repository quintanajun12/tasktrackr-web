@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
            <li class="breadcrumb-item"><a href="{{ route('students.loans.index', $loan->student) }}">{{ $loan->student->name }}'s Loans</a></li>
            <li class="breadcrumb-item active">Payments</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-3 g-3">
        <div class="col-md-4">
            <div class="card text-bg-light shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Loan Amount</div>
                    <div class="fs-4 fw-bold">₱{{ number_format($totalLoan, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-light shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Paid</div>
                    <div class="fs-4 fw-bold text-success">₱{{ number_format($totalPaid, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-light shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Remaining Balance</div>
                    <div class="fs-4 fw-bold {{ $isFullyPaid ? 'text-success' : 'text-danger' }}">
                        ₱{{ number_format($remaining, 2) }}
                    </div>
                    @if($isFullyPaid)
                        <span class="badge bg-success mt-1">Fully Paid</span>
                    @else
                        <span class="badge bg-warning mt-1">Balance Remaining</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0">Payments — {{ $loan->loan_type }} Loan</h5>
            @if(!$isFullyPaid)
                <a href="{{ route('loans.payments.create', $loan) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Add Payment
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Payment Amount</th>
                            <th>Payment Date</th>
                            <th>Payment Method</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>₱{{ number_format($payment->payment_amount, 2) }}</td>
                                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td class="text-end">
                                    <a href="{{ route('loans.payments.edit', [$loan, $payment]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('loans.payments.destroy', [$loan, $payment]) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this payment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No payments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
