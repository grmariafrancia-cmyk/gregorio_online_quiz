@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Student Dashboard</h1>
        <p>Welcome, {{ $user->username }}!</p>
    </div>
    <!-- NEW Link for Grades -->
    <a href="/my-grades" class="btn btn-outline-primary">View My Grade History</a>
</div>

<h4 class="mb-3">Available Quizzes</h4>
<div class="row">
    @foreach($quizzes as $quiz)
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $quiz->title }}</h5>
                <p class="card-text text-muted">
                    Points: {{ $quiz->total_points }} <br>
                    Time Limit: {{ $quiz->time_limit_minutes }} mins
                </p>
                <div class="mt-auto">
                    <a href="/quiz/{{ $quiz->quiz_id }}" class="btn btn-success w-100">Take Quiz</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection