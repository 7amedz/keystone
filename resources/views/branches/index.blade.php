@extends('layouts.app')

@section('title', 'Branches')

@section('content')
    <div class="card">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>City</th>
                    <th>Departments</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($branches as $branch)
                    <tr>
                        <td>{{ $branch->name }}</td>
                        <td>{{ $branch->city ?? '—' }}</td>
                        <td>{{ $branch->departments_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-secondary">No branches yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
