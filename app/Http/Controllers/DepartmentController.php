<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::with(['branch', 'manager'])->orderBy('name')->get();

        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches = Branch::orderBy('name')->get();
        $managers = User::permission('approve timesheets')->orderBy('name')->get();

        return view('departments.create', compact('branches', 'managers'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('departments')->where('branch_id', $request->branch_id),
            ],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'manager_id' => ['nullable', Rule::in(User::permission('approve timesheets')->pluck('id'))],
            'description' => ['nullable', 'string'], ]);
        Department::create($data);

        return redirect()->route('departments.index')->with('status', 'Department created.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(Department $department)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        $branches = Branch::orderBy('name')->get();
        $managers = User::permission('approve timesheets')->orderBy('name')->get();

        return view('departments.edit', compact('department', 'branches', 'managers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('departments')->where('branch_id', $request->branch_id)->ignore($department),
            ],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'manager_id' => ['nullable', Rule::in(User::permission('approve timesheets')->pluck('id'))],
            'description' => ['nullable', 'string'],
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('status', 'Department updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        if ($department->users()->exists()) {
            return back()->withErrors(['department' => 'This department still has people.']);
        }

        $department->delete();

        return redirect()->route('departments.index')->with('status', 'Department deleted.');
    }

    //
}
