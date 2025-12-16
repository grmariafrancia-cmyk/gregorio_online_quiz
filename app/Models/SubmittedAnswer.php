<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubmittedAnswer extends Model
{
    use HasFactory;

    protected $table = 'submitted_answer';
    protected $primaryKey = 'submitted_id';
    public $timestamps = false; // Disables created_at/updated_at

    protected $fillable = [
        'submission_id', 
        'question_id', 
        'selected_option_id', 
        'answer_text', 
        'is_correct', 
        'score_awarded'
    ];
}