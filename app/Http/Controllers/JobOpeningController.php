<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use Illuminate\Http\Request;

class JobOpeningController extends Controller
{
    public function index()
    {
        $jobOpenings = JobOpening::with('department')
            ->latest()
            ->paginate(20);

        return view('job-openings.index', compact('jobOpenings'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(JobOpening $jobOpening)
    {
        //
    }

    public function edit(JobOpening $jobOpening)
    {
        //
    }

    public function update(Request $request, JobOpening $jobOpening)
    {
        //
    }

    public function destroy(JobOpening $jobOpening)
    {
        //
    }
}
