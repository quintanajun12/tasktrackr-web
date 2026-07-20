<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Show all loans belonging ONLY to the given student.
     * Supports search (by loan type/status) and sorting, paginated.
     */
    public function index(Request $request, User $user)
    {
        $query = $user->loans();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('loan_type', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $allowedSorts = ['loan_amount', 'loan_type', 'status', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        $loans = $query->orderBy($sort, $direction)
                        ->paginate(10)
                        ->withQueryString();

        return view('loans.index', compact('user', 'loans', 'search', 'sort', 'direction'));
    }

    public function create(User $user)
    {
        return view('loans.create', compact('user'));
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'loan_amount' => 'required|numeric|min:0.01',
            'loan_type'   => 'required|in:Tuition,Books,Living Expenses',
            'status'      => 'required|in:Pending,Approved,Disbursed',
        ]);

        $user->loans()->create($validated);

        return redirect()
            ->route('users.loans.index', $user)
            ->with('success', 'Loan created successfully.');
    }

    public function show(User $user, Loan $loan)
    {
        // Guard against loan_id belonging to a different student via URL tampering
        abort_unless($loan->user_id === $user->id, 404);

        return view('loans.show', compact('user', 'loan'));
    }

    public function edit(User $user, Loan $loan)
    {
        abort_unless($loan->user_id === $user->id, 404);

        return view('loans.edit', compact('user', 'loan'));
    }

    public function update(Request $request, User $user, Loan $loan)
    {
        abort_unless($loan->user_id === $user->id, 404);

        $validated = $request->validate([
            'loan_amount' => 'required|numeric|min:0.01',
            'loan_type'   => 'required|in:Tuition,Books,Living Expenses',
            'status'      => 'required|in:Pending,Approved,Disbursed',
        ]);

        $loan->update($validated);

        return redirect()
            ->route('users.loans.index', $user)
            ->with('success', 'Loan updated successfully.');
    }

    public function destroy(User $user, Loan $loan)
    {
        abort_unless($loan->user_id === $user->id, 404);

        $loan->delete(); // cascades to payments via FK

        return redirect()
            ->route('users.loans.index', $user)
            ->with('success', 'Loan deleted successfully.');
    }
}
