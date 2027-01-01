@extends('layouts.app')

@section('title', 'Users')

@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary">New user</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-3">
        <div class="col-md">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Name or email" aria-label="Name or email">
        </div>
        <div class="col-md">
            <select name="role" class="form-select" aria-label="Role">
                <option value="">All roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected(request('role') === $role->name)>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md">
            <select name="department" class="form-select" aria-label="Department">
                <option value="">All departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected(request('department') == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md">
            <select name="status" class="form-select" aria-label="Status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-md-auto">
            <button class="btn">Filter</button>
        </div>
    </form>

    <div class="card">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->first()?->name ?? '—' }}</td>
                        <td>{{ $user->department?->name ?? '—' }}</td>
                        <td>{{ ucfirst($user->status) }}</td>
                        <td>
                            @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm">Edit</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-secondary">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($users->hasPages())
            <div class="card-footer">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
