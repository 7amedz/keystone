@extends('layouts.app')

@section('title', 'Job openings')

@section('actions')
    <a href="{{ route('job-openings.create') }}" class="btn btn-primary">
        New job opening
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Places</th>
                        <th>Closes</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jobOpenings as $jobOpening)
                        <tr>
                            <td>{{ $jobOpening->title }}</td>
                            <td>{{ $jobOpening->department?->name ?? '—' }}</td>
                            <td>{{ $jobOpening->openings }}</td>
                            <td>{{ $jobOpening->closes_at?->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                @if ($jobOpening->status === 'open')
                                    <span class="badge bg-success text-white">open</span>
                                @else
                                    <span class="badge bg-secondary text-white">closed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No job openings yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $jobOpenings->links() }}
    </div>
@endsection
