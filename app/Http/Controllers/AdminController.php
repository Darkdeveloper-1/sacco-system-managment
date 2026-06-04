<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Show the unified "Add New" page with forms for member, saving, and loan.
     */
    public function create(): View
    {
        $members = Member::orderBy('name')->get();

        return view('admin.create', compact('members'));
    }
}
