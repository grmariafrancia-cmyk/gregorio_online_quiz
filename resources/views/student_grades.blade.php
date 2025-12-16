@extends('layout')

@section('content')
<div class="mb-3">
    <a href="/dashboard" class="btn btn-secondary">&larr; Back to Dashboard</a>
</div>

<h2 class="mb-4">My Quiz History</h2>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Quiz Title</th>
                    <th>Date Taken</th>
                    <th>Your Score</th>
                    <th>Total Items</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                <tr>
                    <td>{{ $sub->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($sub->submitted_at)->format('M d, Y h:i A') }}</td>
                    <td class="fw-bold text-primary">{{ $sub->total_score }}</td>
                    <td>{{ $sub->total_points }}</td>
                    <td>{{ $sub->feedback }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">You haven't taken any quizzes yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection