<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(): View
    {
        $member = Auth::guard('member')->user();
        $member->load(['savings', 'loans']);

        return view('member.dashboard', compact('member'));
    }
}
