<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with('member', 'repayments')
            ->latest()
            ->paginate(15);

        return view('loans.index', compact('loans'));
    }

    public function create(Request $request): View
    {
        $members = Member::all();
        $selectedMemberId = $request->query('member_id');

        return view('loans.create', compact('members', 'selectedMemberId'));
    }

    public function show(Loan $loan): View
    {
        $loan->load('member', 'repayments');

        return view('loans.show', compact('loan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,member_id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'date' => ['required', 'date'],
        ]);

        Loan::create($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Loan recorded successfully.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $loan->delete();

        return redirect()->back()
            ->with('success', 'Loan record deleted successfully.');
    }
}
