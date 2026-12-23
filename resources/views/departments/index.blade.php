@extends('layouts.app')

@section('title', 'Departments')

@section('actions')
    @can('manage departments')
        <a href="{{ route('departments.create') }}" class = "btn btn-primary">New Department</a>
    @endcan
@endsection

@section('content')
    <div class="card">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Branch</th>
                    <th>Manager</th>
                    @can('manage departments')
                        <th class="w-1"></th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td>{{ $department->name }}</td>
                        <td>{{ $department->branch?->name ?? '—' }}</td>
                        <td>{{ $department->manager?->name ?? '—' }}</td>
                        @can('manage departments')
                            <td>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm">Edit</a>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-secondary">No departments yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
