<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Submission;
use App\Models\SubmittedAnswer;
use App\Models\Teacher;
use App\Models\Course;
use Carbon\Carbon;

class SystemController extends Controller
{
    // 1. Show Login Page
    public function showLogin() {
        return view('login');
    }

    // 2. Handle Login Logic
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');
        
        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password_hash)) {
            Auth::login($user);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // 3. Handle Logout
    public function logout() {
        Auth::logout();
        return redirect('/');
    }

    // 4. Dashboard (Updated Logic to detect Teacher correctly)
    public function dashboard() {
        $user = Auth::user();

        // Check if user exists in the 'teachers' table
        $isTeacher = Teacher::where('user_id', $user->user_id)->exists();
        
        // Check if user is admin (hardcoded for safety based on seeder)
        $isAdmin = $user->username === 'sys_admin';

        if ($isTeacher || $isAdmin) {
            // Teacher Dashboard Logic
            // Get quizzes created by this teacher
            $quizzes = Quiz::where('instructor_id', $user->user_id)->get();
            
            // Get recent submissions for these quizzes
            $recentSubmissions = Submission::join('quizzez', 'submissions.quiz_id', '=', 'quizzez.quiz_id')
                ->join('user', 'submissions.student_id', '=', 'user.user_id') // Join with user table to get student name
                ->where('quizzez.instructor_id', $user->user_id)
                ->select('submissions.*', 'quizzez.title as quiz_title', 'user.username as student_name')
                ->orderBy('submissions.submitted_at', 'desc')
                ->limit(5)
                ->get();

            return view('teacher_dashboard', compact('user', 'quizzes', 'recentSubmissions'));
        } else {
            // Student Dashboard Logic
            $quizzes = Quiz::with('questions')->get();
            return view('student_dashboard', compact('user', 'quizzes'));
        }
    }

    // 5. Take Quiz Page (Student)
    public function takeQuiz($id) {
        $quiz = Quiz::with('questions.options')->findOrFail($id);
        return view('take_quiz', compact('quiz'));
    }

    // 6. Submit Quiz Logic
    public function submitQuiz(Request $request, $id) {
        $user = Auth::user();
        $quiz = Quiz::with('questions.options')->findOrFail($id);
        
        $totalScore = 0;
        $answersToSave = [];

        foreach ($quiz->questions as $question) {
            $inputName = 'q_' . $question->question_id;
            $selectedOptionId = $request->input($inputName);

            if ($selectedOptionId) {
                $selectedOption = $question->options->where('question_option_id', $selectedOptionId)->first();
                $isCorrect = $selectedOption && $selectedOption->is_correct;
                $points = $isCorrect ? $question->points : 0;
                $totalScore += $points;

                $answersToSave[] = [
                    'question_id' => $question->question_id,
                    'selected_option_id' => $selectedOptionId,
                    'is_correct' => $isCorrect,
                    'score_awarded' => $points
                ];
            }
        }

        $submission = Submission::create([
            'quiz_id' => $quiz->quiz_id,
            'student_id' => $user->user_id,
            'submitted_at' => Carbon::now(),
            'graded_at' => Carbon::now(),
            'total_score' => $totalScore,
            'feedback' => 'System Auto-graded'
        ]);

        foreach ($answersToSave as $ans) {
            SubmittedAnswer::create([
                'submission_id' => $submission->submission_id,
                'question_id' => $ans['question_id'],
                'selected_option_id' => $ans['selected_option_id'],
                'is_correct' => $ans['is_correct'],
                'score_awarded' => $ans['score_awarded']
            ]);
        }

        return redirect('/dashboard')->with('success', "Quiz Submitted! Your score: $totalScore / " . $quiz->total_points);
    }

    // 7. Show Create Quiz Form (NEW)
    public function createQuiz() {
        // Kunin ang courses para mapili kung saang subject ang quiz
        $courses = Course::all(); 
        return view('create_quiz', compact('courses'));
    }

    // 8. Save the Quiz to Database (NEW)
    public function storeQuiz(Request $request) {
        $user = Auth::user();

        // 1. Validate Input
        $request->validate([
            'title' => 'required',
            'course_id' => 'required',
            'time_limit' => 'required|numeric',
            'questions' => 'required|array'
        ]);

        // 2. Calculate Total Points automatically based on questions
        $calculatedTotalPoints = 0;
        if(isset($request->questions)) {
            foreach ($request->questions as $q) {
                $calculatedTotalPoints += $q['points'];
            }
        }

        // 3. Create Quiz Record
        $quiz = Quiz::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'instructor_id' => $user->user_id,
            'total_points' => $calculatedTotalPoints,
            'time_limit_minutes' => $request->time_limit,
            'available_from' => Carbon::parse($request->available_from),
            'available_until' => Carbon::parse($request->available_until),
        ]);

        // 4. Loop through Questions and Save
        if(isset($request->questions)) {
            foreach ($request->questions as $qData) {
                // Save Question
                $question = Question::create([
                    'quiz_id' => $quiz->quiz_id,
                    'question_text' => $qData['text'],
                    'question_type' => 'multiple_choice', // Defaulting to multiple choice
                    'points' => $qData['points']
                ]);

                // Save Options for this Question
                // Form logic sends 'correct_index' (0, 1, 2, or 3) and 'options' array
                foreach ($qData['options'] as $key => $optText) {
                    // Check if this option key matches the selected correct_index
                    $isCorrect = ($key == $qData['correct_index']) ? 1 : 0;

                    QuestionOption::create([
                        'question_id' => $question->question_id,
                        'option_text' => $optText,
                        'is_correct' => $isCorrect
                    ]);
                }
            }
        }

        return redirect('/dashboard')->with('success', 'New Quiz Created Successfully!');
    }

    // 9. Delete Quiz (Teacher)
    public function deleteQuiz($id) {
        $quiz = Quiz::findOrFail($id);
        
        // Ensure only the creator can delete (or admin)
        if(Auth::id() != $quiz->instructor_id && Auth::user()->username != 'sys_admin') {
            return back()->with('error', 'Unauthorized Action');
        }

        // Delete related data manually (since we didn't use cascade on DB constraints in migration)
        foreach($quiz->questions as $q) {
            \App\Models\QuestionOption::where('question_id', $q->question_id)->delete();
        }
        Question::where('quiz_id', $id)->delete();
        Submission::where('quiz_id', $id)->delete();
        
        $quiz->delete();

        return back()->with('success', 'Quiz deleted successfully.');
    }

    // 10. View Quiz Results (Teacher)
    public function quizResults($id) {
        $quiz = Quiz::findOrFail($id);
        
        // Get all submissions for this quiz with student info
        $submissions = Submission::join('user', 'submissions.student_id', '=', 'user.user_id')
            ->where('submissions.quiz_id', $id)
            ->select('submissions.*', 'user.username', 'user.email')
            ->orderBy('submissions.total_score', 'desc')
            ->get();

        return view('quiz_results', compact('quiz', 'submissions'));
    }

    // 11. Student Grade History (Student)
    public function studentGrades() {
        $user = Auth::user();
        
        $submissions = Submission::join('quizzez', 'submissions.quiz_id', '=', 'quizzez.quiz_id')
            ->where('submissions.student_id', $user->user_id)
            ->select('submissions.*', 'quizzez.title', 'quizzez.total_points')
            ->orderBy('submissions.submitted_at', 'desc')
            ->get();

        return view('student_grades', compact('submissions'));
    }
}