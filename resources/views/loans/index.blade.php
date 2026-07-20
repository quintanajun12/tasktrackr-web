@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Students</a></li>
            <li class="breadcrumb-item active">{{ $user->name }}'s Loans</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Loans for {{ $user->name }}</h5>
            <a href="{{ route('users.loans.create', $user) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Create Loan
            </a>
        </div>

        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by type or status"
                           value="{{ $search }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'loan_amount', 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                                    Loan Amount
                                </a>
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'loan_type', 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                                    Loan Type
                                </a>
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                                    Status
                                </a>
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}">
                                    Created Date
                                </a>
                            </th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $loan)
                            <tr>
                                <td>₱{{ number_format($loan->loan_amount, 2) }}</td>
                                <td>{{ $loan->loan_type }}</td>
                                <td>
                                    @php
                                        $badge = match($loan->status) {
                                            'Pending' => 'warning',
                                            'Approved' => 'info',
                                            'Disbursed' => 'success',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ $loan->status }}</span>
                                </td>
                                <td>{{ $loan->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{ route('loans.payments.index', $loan) }}" class="btn btn-sm btn-outline-success" title="Payments">
                                        <i class="bi bi-credit-card"></i> Payments
                                    </a>
                                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this loan and all its payments?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No loans found for this student.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection
