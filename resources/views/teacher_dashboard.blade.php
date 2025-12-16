@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Instructor Dashboard</h1>
        <p class="text-muted">Welcome back, {{ $user->username }}</p>
    </div>
    <a href="/create-quiz" class="btn btn-primary">Create New Quiz</a>
</div>

<div class="row">
    <!-- Left Column: My Quizzes -->
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">My Quizzes</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Points</th>
                            <th>Actions</th> <!-- NEW Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $quiz->title }}</span><br>
                                <small class="text-muted">{{ $quiz->time_limit_minutes }} mins</small>
                            </td>
                            <td>{{ $quiz->total_points }} pts</td>
                            <td>
                                <!-- NEW Action Buttons -->
                                <a href="/quiz/{{ $quiz->quiz_id }}/results" class="btn btn-sm btn-info text-white">Results</a>
                                <form action="/quiz/{{ $quiz->quiz_id }}/delete" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this quiz?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-3">No quizzes created yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Recent Student Submissions -->
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Submissions</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentSubmissions as $sub)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">{{ $sub->student_name }}</h6>
                            <small class="text-muted">{{ $sub->quiz_title }}</small>
                        </div>
                        <span class="badge bg-success rounded-pill">{{ $sub->total_score }} pts</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted py-3">No submissions yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection