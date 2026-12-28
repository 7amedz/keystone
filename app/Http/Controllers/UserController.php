<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['roles', 'department'])
            ->when($request->search, fn ($query, $search) => $query->whereAny(['name', 'email'], 'like', "%{$search}%"))
            ->when($request->role, fn ($query, $role) => $query->whereRelation('roles', 'name', $role))
            ->when($request->department, fn ($query, $department) => $query->where('department_id', $department))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
        $roles = Role::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('users.index', compact('users', 'roles', 'departments'));
    }

    public function create()
    {
        $roles = $this->allowedRoles();
        $departments = Department::orderBy('name')->get();

        return view('users.create', compact('roles', 'departments'));
    }

    public function store(Request $request, AccountService $accounts)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', Rule::in($this->allowedRoles()->pluck('name'))],
            'department_id' => ['nullable', 'exists:departments,id'],
        ]);

        $accounts->create($data['name'], $data['email'], $data['role'], $data['department_id'] ?? null);

        return redirect()->route('users.index')->with('status', 'User created. A link to set the password was emailed.');
    }

    public function edit(User $user)
    {
        Gate::authorize('update', $user);

        $roles = $this->allowedRoles();
        $departments = Department::orderBy('name')->get();

        return view('users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'department_id' => ['nullable', 'exists:departments,id'],
        ];

        // Nobody changes their own role or status
        if ($user->isNot($request->user())) {
            $rules['role'] = ['required', Rule::in($this->allowedRoles()->pluck('name'))];
            $rules['status'] = ['required', 'in:active,inactive'];
        }

        $data = $request->validate($rules);

        $user->update(Arr::except($data, 'role'));

        if (isset($data['role'])) {
            $user->syncRoles($data['role']);
        }

        return redirect()->route('users.index')->with('status', 'User updated.');
    }

    private function allowedRoles()
    {
        return Role::orderBy('name')->get()
            ->reject(fn ($role) => $role->name === 'Admin' && ! auth()->user()->hasRole('Admin'));
    }
}
