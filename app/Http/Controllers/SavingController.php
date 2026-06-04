<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Saving;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavingController extends Controller
{
    public function index(): View
    {
        $savings = Saving::with('member')
            ->latest()
            ->paginate(15);

        return view('savings.index', compact('savings'));
    }

    public function create(Request $request): View
    {
        $members = Member::all();
        $selectedMemberId = $request->query('member_id');

        return view('savings.create', compact('members', 'selectedMemberId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,member_id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'date' => ['required', 'date'],
        ]);

        Saving::create($validated);

        return redirect()->route('savings.index')
            ->with('success', 'Saving recorded successfully.');
    }

    public function destroy(Saving $saving): RedirectResponse
    {
        $saving->delete();

        return redirect()->back()
            ->with('success', 'Saving record deleted successfully.');
    }
}
