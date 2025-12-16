<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $table = 'submissions';
    protected $primaryKey = 'submission_id';
    public $timestamps = false; // Disables created_at/updated_at

    protected $fillable = [
        'quiz_id', 
        'student_id', 
        'submitted_at', 
        'graded_at', 
        'total_score', 
        'feedback'
    ];
}