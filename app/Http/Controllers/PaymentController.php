<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Loan $loan)
    {
        $payments = $loan->payments()->orderBy('payment_date', 'desc')->paginate(10);

        $totalLoan  = (float) $loan->loan_amount;
        $totalPaid  = (float) $loan->total_paid;
        $remaining  = $loan->remaining_balance;
        $isFullyPaid = $loan->is_fully_paid;

        return view('payments.index', compact(
            'loan', 'payments', 'totalLoan', 'totalPaid', 'remaining', 'isFullyPaid'
        ));
    }

    public function create(Loan $loan)
    {
        return view('payments.create', compact('loan'));
    }

    public function store(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:Cash,Bank Transfer,Online Payment',
        ]);

        // Business rule: a payment cannot exceed the loan's remaining balance
        if ($validated['payment_amount'] > $loan->remaining_balance) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_amount' => 'Payment amount cannot exceed the remaining balance of '
                        . number_format($loan->remaining_balance, 2) . '.',
                ]);
        }

        $loan->payments()->create($validated);

        return redirect()
            ->route('loans.payments.index', $loan)
            ->with('success', 'Payment recorded successfully.');
    }

    public function edit(Loan $loan, Payment $payment)
    {
        abort_unless($payment->loan_id === $loan->id, 404);

        return view('payments.edit', compact('loan', 'payment'));
    }

    public function update(Request $request, Loan $loan, Payment $payment)
    {
        abort_unless($payment->loan_id === $loan->id, 404);

        $validated = $request->validate([
            'payment_amount' => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:Cash,Bank Transfer,Online Payment',
        ]);

        // Remaining balance excluding the payment currently being edited
        $balanceExcludingThis = $loan->remaining_balance + (float) $payment->payment_amount;

        if ($validated['payment_amount'] > $balanceExcludingThis) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_amount' => 'Payment amount cannot exceed the remaining balance of '
                        . number_format($balanceExcludingThis, 2) . '.',
                ]);
        }

        $payment->update($validated);

        return redirect()
            ->route('loans.payments.index', $loan)
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Loan $loan, Payment $payment)
    {
        abort_unless($payment->loan_id === $loan->id, 404);

        $payment->delete();

        return redirect()
            ->route('loans.payments.index', $loan)
            ->with('success', 'Payment deleted successfully.');
    }
}
