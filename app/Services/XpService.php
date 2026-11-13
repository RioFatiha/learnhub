<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\User;
use App\Models\XpTransaction;
use Illuminate\Support\Facades\DB;

class XpService
{
    public const XP_LESSON_COMPLETE = 25;
    public const XP_QUIZ_PASSED = 50;

    /**
     * Award XP for completing a lesson, if not already awarded.
     */
    public function awardForLesson(User $user, Lesson $lesson, Enrollment $enrollment): ?XpTransaction
    {
        $alreadyAwarded = XpTransaction::where('user_id', $user->id)
            ->where('reference_type', 'lesson')
            ->where('reference_id', $lesson->id)
            ->exists();

        if ($alreadyAwarded) {
            return null;
        }

        return DB::transaction(function () use ($user, $lesson, $enrollment) {
            return XpTransaction::create([
                'user_id' => $user->id,
                'enrollment_id' => $enrollment->id,
                'points' => self::XP_LESSON_COMPLETE,
                'activity_type' => 'lesson_completion',
                'description' => "Menyelesaikan pelajaran: {$lesson->title}",
                'reference_id' => $lesson->id,
                'reference_type' => 'lesson',
            ]);
        });
    }

    /**
     * Award XP for passing a quiz, if not already awarded.
     */
    public function awardForQuiz(User $user, Quiz $quiz, Enrollment $enrollment): ?XpTransaction
    {
        $alreadyAwarded = XpTransaction::where('user_id', $user->id)
            ->where('reference_type', 'quiz')
            ->where('reference_id', $quiz->id)
            ->exists();

        if ($alreadyAwarded) {
            return null;
        }

        return DB::transaction(function () use ($user, $quiz, $enrollment) {
            return XpTransaction::create([
                'user_id' => $user->id,
                'enrollment_id' => $enrollment->id,
                'points' => self::XP_QUIZ_PASSED,
                'activity_type' => 'quiz_passed',
                'description' => "Lulus kuis: {$quiz->title}",
                'reference_id' => $quiz->id,
                'reference_type' => 'quiz',
            ]);
        });
    }
}
