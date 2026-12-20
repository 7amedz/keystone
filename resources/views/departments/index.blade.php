@extends('layouts.app')

@section('title', 'Departments')

@section('actions')
    <a href="{{ route('departments.create')}}"
class = "btn btn-primary">New Department</a>
@endsection

@section('content')
<div class="card">
    <table class="table table-vcenter card-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Branch</th>
                <th>Manager</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td>{{ $department->branch?->name ?? '—' }}</td>
                    <td>{{ $department->manager?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-secondary">No departments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
