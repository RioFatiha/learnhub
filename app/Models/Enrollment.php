<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'course_id',
        'order_item_id',
        'enrolled_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
        ];
    }

    /**
     * Get the user who is enrolled.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course enrolled in.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the order item that created this enrollment.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * Get lesson progress records for this enrollment.
     */
    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Get quiz attempts made under this enrollment.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Get the completion certificate if earned.
     */
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    /**
     * Get the course review written under this enrollment.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Calculate completion progress percentage (0 - 100).
     */
    public function getProgressPercentage(): int
    {
        $totalLessons = $this->course ? $this->course->getTotalLessons() : 0;

        if ($totalLessons === 0) {
            return 0;
        }

        $completedCount = $this->lessonProgress()->count();

        return min(100, (int) round(($completedCount / $totalLessons) * 100));
    }

    /**
     * Check if a specific lesson is completed.
     */
    public function isLessonCompleted(int $lessonId): bool
    {
        return $this->lessonProgress()->where('lesson_id', $lessonId)->exists();
    }

    /**
     * Accessor for progress percentage.
     */
    protected function progressPercentage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getProgressPercentage(),
        );
    }
}
