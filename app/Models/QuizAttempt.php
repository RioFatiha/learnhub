<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'quiz_id',
        'enrollment_id',
        'score',
        'status',
        'submitted_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'decimal:2',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the quiz attempted.
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Get the enrollment under which this attempt was made.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Get the answers submitted in this attempt.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'attempt_id');
    }

    /**
     * Get attempt IDs that count for teacher scores:
     * - If a student has >= 2 attempts for a quiz, only the 2nd attempt is used.
     * - If a student only has 1 attempt and passed, that attempt is used.
     * - If a student failed on the 1st attempt without retaking yet, it is excluded until the 2nd attempt.
     *
     * @param \Illuminate\Support\Collection|array $courseIds
     * @return array<int>
     */
    public static function effectiveTeacherAttemptIds($courseIds): array
    {
        $attempts = self::whereHas('quiz.lesson.chapter.course', function ($q) use ($courseIds) {
            $q->whereIn('id', $courseIds);
        })
            ->orderBy('id')
            ->get(['id', 'quiz_id', 'enrollment_id', 'status']);

        $effectiveIds = [];
        foreach ($attempts->groupBy(fn ($a) => $a->quiz_id . '-' . $a->enrollment_id) as $group) {
            if ($group->count() >= 2) {
                $effectiveIds[] = $group->values()->get(1)->id;
            } elseif ($group->first()->status === 'passed') {
                $effectiveIds[] = $group->first()->id;
            }
        }

        return $effectiveIds;
    }
}
