@extends('layout')

@section('content')
<div class="mb-3">
    <a href="/dashboard" class="btn btn-secondary">&larr; Back to Dashboard</a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Results: {{ $quiz->title }}</h4>
        <span class="badge bg-light text-dark">Total Submissions: {{ $submissions->count() }}</span>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Score</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                <tr>
                    <td>{{ $sub->username }}</td>
                    <td>{{ $sub->email }}</td>
                    <td class="fw-bold">{{ $sub->total_score }} / {{ $quiz->total_points }}</td>
                    <td>{{ \Carbon\Carbon::parse($sub->submitted_at)->format('M d, Y h:i A') }}</td>
                    <td>
                        @if($sub->total_score >= ($quiz->total_points / 2))
                            <span class="badge bg-success">Passed</span>
                        @else
                            <span class="badge bg-danger">Failed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No students have taken this quiz yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection