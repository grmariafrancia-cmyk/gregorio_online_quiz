@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>{{ $quiz->title }}</h3>
    </div>
    <div class="card-body">
        <form action="/quiz/{{ $quiz->quiz_id }}/submit" method="POST">
            @csrf
            
            @foreach($quiz->questions as $index => $q)
                <div class="mb-4">
                    <h5>{{ $index + 1 }}. {{ $q->question_text }} <small class="text-muted">({{ $q->points }} pts)</small></h5>
                    
                    @foreach($q->options as $opt)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" 
                                   name="q_{{ $q->question_id }}" 
                                   value="{{ $opt->question_option_id }}" 
                                   id="opt_{{ $opt->question_option_id }}">
                            <label class="form-check-label" for="opt_{{ $opt->question_option_id }}">
                                {{ $opt->option_text }}
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary btn-lg">Submit Answers</button>
        </form>
    </div>
</div>
@endsection