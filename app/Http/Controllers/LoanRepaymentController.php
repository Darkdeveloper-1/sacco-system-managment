<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanRepayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanRepaymentController extends Controller
{
    public function create(Loan $loan): View
    {
        $loan->load('member');

        return view('repayments.create', compact('loan'));
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $loan->outstandingBalance()],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['loan_id'] = $loan->loan_id;

        LoanRepayment::create($validated);

        $remaining = $loan->fresh()->outstandingBalance();

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Repayment recorded successfully.')
            ->with('info', 'Outstanding balance: ' . number_format($remaining, 2) . ' RWF');
    }

    public function destroy(Loan $loan, LoanRepayment $repayment): RedirectResponse
    {
        $repayment->delete();

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Repayment record deleted successfully.');
    }
}
