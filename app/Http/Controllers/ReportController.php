<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Saving;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dashboard(): View
    {
        $totalMembers = Member::count();
        $totalSavings = (float) Saving::sum('amount');
        $totalLoans = (float) Loan::sum('amount');
        $recentSavings = Saving::with('member')->latest()->take(5)->get();
        $recentLoans = Loan::with('member')->latest()->take(5)->get();

        return view('reports.dashboard', compact(
            'totalMembers',
            'totalSavings',
            'totalLoans',
            'recentSavings',
            'recentLoans'
        ));
    }

    public function memberStatement(Member $member): View
    {
        $member->load(['savings', 'loans']);

        return view('reports.member-statement', compact('member'));
    }
}
