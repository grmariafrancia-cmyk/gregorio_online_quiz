<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Submission;
use App\Models\SubmittedAnswer;
use App\Models\SystemConfiguration;
use Carbon\Carbon;

class OnlineQuizSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Clean Database
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Teacher::truncate();
        Course::truncate();
        Quiz::truncate();
        Question::truncate();
        QuestionOption::truncate();
        Submission::truncate();
        SubmittedAnswer::truncate();
        SystemConfiguration::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. System Config
        SystemConfiguration::create([
            'config_key' => 'grading_logic',
            'config_value' => 'automatic',
            'description' => 'System automatically calculates scores for objective types.'
        ]);

        // 2. Create Users
        $commonPass = Hash::make('password123'); 
        $teacherPass = Hash::make('password321'); 

        $admin = User::create(['username' => 'sys_admin', 'email' => 'admin@edu.ph', 'password_hash' => $commonPass]);
        $teacherUser = User::create(['username' => 'instructor_francia', 'email' => 'francia@edu.ph', 'password_hash' => $teacherPass]);
        $studentUser = User::create(['username' => 'student_yannie', 'email' => 'yannie@edu.ph', 'password_hash' => $commonPass]);

        // 3. Teacher Profile
        Teacher::create(['user_id' => $teacherUser->user_id, 'department' => 'College of Computer Studies']);

        // 4. Create Course
        $course = Course::create([
            'title' => 'Web Systems and Technologies',
            'description' => 'Learning Laravel and Database Design.',
            'created_by' => $teacherUser->user_id
        ]);

        // 5. Create Quiz (UPDATED: 20 pts, 20 mins)
        $quiz = Quiz::create([
            'title' => 'Module 1: Laravel Fundamentals',
            'course_id' => $course->course_id,
            'instructor_id' => $teacherUser->user_id,
            'total_points' => 20, // 10 items * 2 points
            'time_limit_minutes' => 20, // 20 minutes duration
            'available_from' => Carbon::now()->subDay(),
            'available_until' => Carbon::now()->addDays(5),
        ]);

        // 6. Create 10 Questions (2 points each)
        $questionsData = [
            [
                'text' => 'What is the default template engine used by Laravel?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'Twig', 'correct' => 0],
                    ['text' => 'Blade', 'correct' => 1],
                    ['text' => 'Smarty', 'correct' => 0]
                ]
            ],
            [
                'text' => 'Which directory contains the controller files in Laravel?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'app/Http/Controllers', 'correct' => 1],
                    ['text' => 'routes/Controllers', 'correct' => 0],
                    ['text' => 'resources/views', 'correct' => 0]
                ]
            ],
            [
                'text' => 'Which command is used to start the Laravel development server?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'php artisan start', 'correct' => 0],
                    ['text' => 'php artisan run', 'correct' => 0],
                    ['text' => 'php artisan serve', 'correct' => 1]
                ]
            ],
            [
                'text' => 'Laravel is based on which programming language?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'Python', 'correct' => 0],
                    ['text' => 'PHP', 'correct' => 1],
                    ['text' => 'Ruby', 'correct' => 0]
                ]
            ],
            [
                'text' => 'What is the name of Laravel\'s ORM?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'Eloquent', 'correct' => 1],
                    ['text' => 'Hibernate', 'correct' => 0],
                    ['text' => 'Doctrine', 'correct' => 0]
                ]
            ],
            [
                'text' => 'Where are the database configuration settings located?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'config/database.php', 'correct' => 0],
                    ['text' => '.env file', 'correct' => 1],
                    ['text' => 'public/index.php', 'correct' => 0]
                ]
            ],
            [
                'text' => 'Which folder stores the HTML files (Blade templates)?',
                'type' => 'multiple_choice',
                'options' => [
                    ['text' => 'app/Views', 'correct' => 0],
                    ['text' => 'resources/views', 'correct' => 1],
                    ['text' => 'public/views', 'correct' => 0]
                ]
            ],
            [
                'text' => 'Laravel migrations are like version control for your database.',
                'type' => 'true_false',
                'options' => [
                    ['text' => 'True', 'correct' => 1],
                    ['text' => 'False', 'correct' => 0]
                ]
            ],
            [
                'text' => 'The ".env" file should be committed to Github/Version Control.',
                'type' => 'true_false',
                'options' => [
                    ['text' => 'True', 'correct' => 0],
                    ['text' => 'False', 'correct' => 1]
                ]
            ],
            [
                'text' => 'Middleware provides a convenient mechanism for inspecting HTTP requests.',
                'type' => 'true_false',
                'options' => [
                    ['text' => 'True', 'correct' => 1],
                    ['text' => 'False', 'correct' => 0]
                ]
            ]
        ];

        // Store generated questions to link answers later
        $createdQuestions = []; 

        foreach ($questionsData as $qData) {
            $q = Question::create([
                'quiz_id' => $quiz->quiz_id,
                'question_text' => $qData['text'],
                'question_type' => $qData['type'],
                'points' => 2 // 2 Points each
            ]);

            foreach ($qData['options'] as $optData) {
                $opt = QuestionOption::create([
                    'question_id' => $q->question_id,
                    'option_text' => $optData['text'],
                    'is_correct' => $optData['correct']
                ]);
                
                // If this is the correct answer, store it for the sample submission
                if ($optData['correct'] == 1) {
                    $createdQuestions[] = [
                        'q_id' => $q->question_id,
                        'opt_id' => $opt->question_option_id
                    ];
                }
            }
        }

        // 7. Create Submission (Perfect Score Sample for Yannie)
        $submission = Submission::create([
            'quiz_id' => $quiz->quiz_id,
            'student_id' => $studentUser->user_id,
            'submitted_at' => Carbon::now(),
            'graded_at' => Carbon::now(),
            'total_score' => 20, // 10 items * 2 points
            'feedback' => 'Perfect score, Yannie!'
        ]);

        // 8. Log Answers
        foreach ($createdQuestions as $ans) {
            SubmittedAnswer::create([
                'submission_id' => $submission->submission_id,
                'question_id' => $ans['q_id'],
                'selected_option_id' => $ans['opt_id'],
                'is_correct' => 1,
                'score_awarded' => 2 // 2 Points
            ]);
        }

        $this->command->info('Database updated: 10 Questions, 2 Points each, 20 Mins duration.');
    }
}