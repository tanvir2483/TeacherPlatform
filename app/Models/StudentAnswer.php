<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAnswer extends Model
{
    protected $fillable = [
        'submission_id',
        'question_id',
        'student_answer',
        'match_percent',
        'obtained_marks',
    ];

    protected function casts(): array
    {
        return [
            'match_percent' => 'decimal:2',
            'obtained_marks' => 'decimal:2',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
