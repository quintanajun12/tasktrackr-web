@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white">
            <h5 class="mb-0">Create Loan for {{ $student->name }}</h5>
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

            <form method="POST" action="{{ route('students.loans.store', $student) }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Loan Amount</label>
                    <input type="number" step="0.01" min="0.01" name="loan_amount" class="form-control"
                           value="{{ old('loan_amount') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Loan Type</label>
                    <select name="loan_type" class="form-select" required>
                        <option value="">-- Select Type --</option>
                        @foreach (['Tuition', 'Books', 'Living Expenses'] as $type)
                            <option value="{{ $type }}" @selected(old('loan_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach (['Pending', 'Approved', 'Disbursed'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'Pending') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('students.loans.index', $student) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
