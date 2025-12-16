<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    protected $table = 'question_options';
    protected $primaryKey = 'question_option_id';
    public $timestamps = false; // Disable timestamps

    protected $fillable = ['question_id', 'option_text', 'is_correct'];
}