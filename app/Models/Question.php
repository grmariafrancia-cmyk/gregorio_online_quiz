<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $table = 'question';
    protected $primaryKey = 'question_id';
    public $timestamps = false; // Disables created_at/updated_at

    protected $fillable = ['quiz_id', 'question_text', 'question_type', 'points'];

    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }
}