@extends('layout')

@section('content')
<div class="container pb-5">
    <h2 class="mb-4">Create New Quiz</h2>

    <form action="/store-quiz" method="POST">
        @csrf

        <!-- Quiz Details Card -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">Quiz Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Quiz Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Midterm Exam">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Course</label>
                        <select name="course_id" class="form-select" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->course_id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Time Limit (Minutes)</label>
                        <input type="number" name="time_limit" class="form-control" value="30" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Available From</label>
                        <input type="datetime-local" name="available_from" class="form-control" required value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Available Until</label>
                        <input type="datetime-local" name="available_until" class="form-control" required value="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Questions Container -->
        <div id="questions-container">
            <!-- Questions will be added here by JavaScript -->
        </div>

        <button type="button" class="btn btn-secondary w-100 mb-3" onclick="addQuestion()">+ Add New Question</button>
        <button type="submit" class="btn btn-success btn-lg w-100">Save & Publish Quiz</button>
    </form>
</div>

<script>
    let questionCount = 0;

    // Function to add a new question block
    function addQuestion() {
        const container = document.getElementById('questions-container');
        
        const html = `
        <div class="card mb-3 border-secondary">
            <div class="card-body bg-light">
                <div class="d-flex justify-content-between">
                    <h5>Question ${questionCount + 1}</h5>
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.card').remove()">Remove</button>
                </div>
                
                <div class="mb-2">
                    <label>Question Text</label>
                    <input type="text" name="questions[${questionCount}][text]" class="form-control" required placeholder="Enter question here...">
                </div>
                
                <div class="mb-2">
                    <label>Points</label>
                    <input type="number" name="questions[${questionCount}][points]" class="form-control" value="2" style="width: 100px;">
                </div>

                <label>Options (Select the circle for the correct answer)</label>
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="questions[${questionCount}][correct_index]" value="0" checked required>
                    </div>
                    <input type="text" name="questions[${questionCount}][options][0]" class="form-control" placeholder="Option A" required>
                </div>
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="questions[${questionCount}][correct_index]" value="1" required>
                    </div>
                    <input type="text" name="questions[${questionCount}][options][1]" class="form-control" placeholder="Option B" required>
                </div>
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="questions[${questionCount}][correct_index]" value="2" required>
                    </div>
                    <input type="text" name="questions[${questionCount}][options][2]" class="form-control" placeholder="Option C" required>
                </div>
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="questions[${questionCount}][correct_index]" value="3" required>
                    </div>
                    <input type="text" name="questions[${questionCount}][options][3]" class="form-control" placeholder="Option D" required>
                </div>
            </div>
        </div>
        `;

        // Append html string to container
        const div = document.createElement('div');
        div.innerHTML = html;
        container.appendChild(div.firstElementChild);
        
        questionCount++;
    }

    // Add one question by default on load
    window.onload = function() {
        addQuestion();
    };
</script>
@endsection