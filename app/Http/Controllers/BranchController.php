<?php

namespace App\Http\Controllers;

use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('departments')->orderBy('name')->get();

        return view('branches.index', compact('branches'));
    }
}
