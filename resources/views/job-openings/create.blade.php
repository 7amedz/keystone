@extends('layouts.app')

@section('title', 'New job opening')

@section('actions')
    <a href="{{ route('job-openings.index') }}" class="btn btn-link">
        Cancel
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">New job opening</h3>
                </div>

                <form action="{{ route('job-openings.store') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label required">Title</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                maxlength="255"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="5"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department</label>
                            <select
                                name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror"
                            >
                                <option value="">None</option>

                                @foreach ($departments as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        @selected(old('department_id') == $department->id)
                                    >
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Number of places</label>
                            <input
                                type="number"
                                name="openings"
                                class="form-control @error('openings') is-invalid @enderror"
                                value="{{ old('openings', 1) }}"
                                min="1"
                                step="1"
                                required
                            >
                            @error('openings')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apply before</label>
                            <input
                                type="date"
                                name="closes_at"
                                class="form-control @error('closes_at') is-invalid @enderror"
                                value="{{ old('closes_at') }}"
                            >
                            @error('closes_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Status</label>
                            <select
                                name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="open" @selected(old('status', 'open') == 'open')>
                                    Open
                                </option>
                                <option value="closed" @selected(old('status') == 'closed')>
                                    Closed
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
