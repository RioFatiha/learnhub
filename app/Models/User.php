<?php

namespace App\Models;

use App\Support\PasswordResetLogHelper;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    /**
     * Get orders placed by this user.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get course enrollments for this user.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get XP transactions for this user.
     */
    public function xpTransactions(): HasMany
    {
        return $this->hasMany(XpTransaction::class);
    }

    /**
     * Get certificates earned by this user through enrollments.
     */
    public function certificates(): HasManyThrough
    {
        return $this->hasManyThrough(Certificate::class, Enrollment::class);
    }

    /**
     * Get quiz attempts made by this user through enrollments.
     */
    public function quizAttempts(): HasManyThrough
    {
        return $this->hasManyThrough(QuizAttempt::class, Enrollment::class);
    }

    /**
     * Check if user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a teacher.
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Check if user is a student.
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Get courses taught by this teacher.
     */
    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    /**
     * Get total XP points earned by user.
     */
    public function getTotalXp(): int
    {
        return (int) $this->xpTransactions()->sum('points');
    }

    /**
     * Calculate user level based on total XP.
     * Level 1: 0-99 XP
     * Level 2: 100-249 XP
     * Level 3: 250-499 XP
     * Level 4: 500-799 XP
     * Level 5: 800+ XP
     */
    public function getLevel(): int
    {
        $xp = $this->getTotalXp();

        return match (true) {
            $xp >= 800 => 5,
            $xp >= 500 => 4,
            $xp >= 250 => 3,
            $xp >= 100 => 2,
            default => 1,
        };
    }

    /**
     * Get formatted level name (e.g., 'Level 1').
     */
    public function getLevelName(): string
    {
        return 'Level ' . $this->getLevel();
    }

    /**
     * Get XP progression data towards the next level.
     *
     * @return array{current: int, needed: int, percentage: int}
     */
    public function getXpForNextLevel(): array
    {
        $totalXp = $this->getTotalXp();
        $level = $this->getLevel();

        $tiers = [
            1 => ['min' => 0, 'next' => 100],
            2 => ['min' => 100, 'next' => 250],
            3 => ['min' => 250, 'next' => 500],
            4 => ['min' => 500, 'next' => 800],
        ];

        if ($level >= 5) {
            return [
                'current' => $totalXp,
                'needed' => 0,
                'percentage' => 100,
            ];
        }

        $tier = $tiers[$level];
        $currentInTier = $totalXp - $tier['min'];
        $tierTotal = $tier['next'] - $tier['min'];
        $needed = max(0, $tier['next'] - $totalXp);
        $percentage = min(100, (int) round(($currentInTier / $tierTotal) * 100));

        return [
            'current' => $currentInTier,
            'needed' => $needed,
            'percentage' => $percentage,
        ];
    }

    /**
     * Check if user is enrolled in a specific course.
     */
    public function isEnrolledIn($courseId): bool
    {
        return $this->enrollments()->where('course_id', $courseId)->exists();
    }

    /**
     * Send the password reset notification (compact & auto-cleaned when MAIL_MAILER=log).
     */
    public function sendPasswordResetNotification($token): void
    {
        if (config('mail.default') === 'log') {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $this->getEmailForPasswordReset(),
            ], false));

            PasswordResetLogHelper::logResetLink($this->getEmailForPasswordReset(), $url);
            return;
        }

        $this->notify(new ResetPassword($token));
    }
}
