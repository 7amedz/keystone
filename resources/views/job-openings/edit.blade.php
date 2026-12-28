@extends('layouts.app')

@section('title', 'Edit job opening')

@section('actions')
    <a href="{{ route('job-openings.index') }}" class="btn btn-secondary">
        Cancel
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('job-openings.update', $jobOpening) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label" for="title">Title</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $jobOpening->title) }}"
                        required
                        maxlength="255"
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="5"
                    >{{ old('description', $jobOpening->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="department_id">Department</label>
                    <select
                        name="department_id"
                        id="department_id"
                        class="form-select @error('department_id') is-invalid @enderror"
                    >
                        <option value="">None</option>
                        @foreach ($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                @selected(old('department_id', $jobOpening->department_id) == $department->id)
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
                    <label class="form-label" for="openings">Number of places</label>
                    <input
                        type="number"
                        name="openings"
                        id="openings"
                        class="form-control @error('openings') is-invalid @enderror"
                        value="{{ old('openings', $jobOpening->openings) }}"
                        min="1"
                        required
                    >
                    @error('openings')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="closes_at">Apply before</label>
                    <input
                        type="date"
                        name="closes_at"
                        id="closes_at"
                        class="form-control @error('closes_at') is-invalid @enderror"
                        value="{{ old('closes_at', $jobOpening->closes_at?->format('Y-m-d')) }}"
                    >
                    @error('closes_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select
                        name="status"
                        id="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="open" @selected(old('status', $jobOpening->status) == 'open')>
                            Open
                        </option>
                        <option value="closed" @selected(old('status', $jobOpening->status) == 'closed')>
                            Closed
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save
                </button>

                <a href="{{ route('job-openings.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@endsection
