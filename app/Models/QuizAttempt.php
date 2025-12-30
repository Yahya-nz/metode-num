<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'participant_name',
        'score',
        'total_points',
        'correct_answers',
        'total_questions',
        'answers',
        'started_at',
        'completed_at',
        'time_taken',
    ];

    protected $casts = [
        'answers' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function getScorePercentageAttribute()
    {
        if ($this->total_points == 0) {
            return 0;
        }
        return round(($this->score / $this->total_points) * 100, 2);
    }

    public function isPassed()
    {
        return $this->score_percentage >= $this->quiz->passing_score;
    }
}
