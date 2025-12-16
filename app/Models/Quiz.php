<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quizzez'; 
    protected $primaryKey = 'quiz_id';
    public $timestamps = false; // Disables created_at/updated_at

    protected $fillable = [
        'title', 
        'course_id', 
        'instructor_id', 
        'total_points', 
        'time_limit_minutes', 
        'available_from', 
        'available_until'
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }
}