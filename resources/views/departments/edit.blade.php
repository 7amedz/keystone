@extends('layouts.app')

@section('title', 'Edit department')

@section('content')
<div class="card">
    <form method="POST" action="{{ route('departments.update', $department) }}" class="card-body" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $department->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="branch_id">Branch</label>
            <select id="branch_id" name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                <option value="">None</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id', $department->branch_id) == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
            @error('branch_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="manager_id">Manager</label>
            <select id="manager_id" name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                <option value="">None</option>
                @foreach ($managers as $manager)
                    <option value="{{ $manager->id }}" @selected(old('manager_id', $department->manager_id) == $manager->id)>{{ $manager->name }}</option>
                @endforeach
            </select>
            @error('manager_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('departments.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
