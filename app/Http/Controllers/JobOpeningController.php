<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\Department;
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
        $departments = Department::orderBy('name')->get();

        return view('job-openings.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'openings' => 'required|integer|min:1',
            'closes_at' => 'nullable|date',
            'status' => 'required|in:' . implode(',', JobOpening::STATUSES),
        ]);

        JobOpening::create($validated);

        return redirect()
            ->route('job-openings.index')
            ->with('status', 'Job opening created.');
    }

    public function show(JobOpening $jobOpening)
    {
        //
    }

    public function edit(JobOpening $jobOpening)
    {
        $departments = Department::orderBy('name')->get();

        return view('job-openings.edit', compact('jobOpening', 'departments'));
    }

    public function update(Request $request, JobOpening $jobOpening)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'openings' => 'required|integer|min:1',
            'closes_at' => 'nullable|date',
            'status' => 'required|in:' . implode(',', JobOpening::STATUSES),
        ]);

        $jobOpening->update($validated);

        return redirect()
            ->route('job-openings.index')
            ->with('status', 'Job opening updated.');
    }

    public function destroy(JobOpening $jobOpening)
    {
        $jobOpening->delete();

        return redirect()
            ->route('job-openings.index')
            ->with('status', 'Job opening deleted.');
    }
}
