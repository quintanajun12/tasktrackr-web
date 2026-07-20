@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Add Payment</h5>
            <small class="text-muted">Remaining Balance: ₱{{ number_format($loan->remaining_balance, 2) }}</small>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('loans.payments.store', $loan) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Payment Amount</label>
                    <input type="number" step="0.01" min="0.01" max="{{ $loan->remaining_balance }}"
                           name="payment_amount" class="form-control" value="{{ old('payment_amount') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date" class="form-control"
                           value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Select Method --</option>
                        @foreach (['Cash', 'Bank Transfer', 'Online Payment'] as $method)
                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('loans.payments.index', $loan) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
