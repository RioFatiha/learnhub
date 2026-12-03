<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Services\XpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningController extends Controller
{
    /**
     * Show the learning room for a course and specific lesson.
     */
    public function show(Course $course, ?Lesson $lesson = null): View|RedirectResponse
    {
        $user = auth()->user();
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();

        // If not enrolled, check if this is an allowed preview lesson
        if (!$enrollment) {
            if ($lesson && $lesson->is_preview) {
                // allow preview
            } else {
                return redirect()->route('student.checkout', $course)
                    ->with('error', 'Anda harus mendaftar ke kursus ini terlebih dahulu.');
            }
        }

        // Load chapters and ordered lessons
        $course->load([
            'category',
            'chapters' => function ($query) {
                $query->orderBy('order_number')->with(['lessons' => function ($q) {
                    $q->orderBy('order_number')->with(['quiz', 'contents']);
                }]);
            },
        ]);

        $allLessons = $course->chapters->flatMap->lessons;

        // Determine active lesson
        if (!$lesson) {
            if ($enrollment) {
                // Find first incomplete lesson
                $completedLessonIds = $enrollment->lessonProgress()->pluck('lesson_id')->toArray();
                $lesson = $allLessons->first(fn ($l) => !in_array($l->id, $completedLessonIds)) ?? $allLessons->first();
            } else {
                $lesson = $allLessons->first(fn ($l) => $l->is_preview) ?? $allLessons->first();
            }
        }

        if (!$lesson) {
            abort(404, 'Materi pelajaran belum tersedia.');
        }

        // Check if current lesson is completed
        $isCompleted = false;
        $completedLessonIds = [];
        if ($enrollment) {
            $completedLessonIds = $enrollment->lessonProgress()->pluck('lesson_id')->toArray();
            $isCompleted = in_array($lesson->id, $completedLessonIds);
        }

        // Find previous and next lesson
        $currentIndex = $allLessons->search(fn ($item) => $item->id === $lesson->id);
        $previousLesson = $currentIndex > 0 ? $allLessons->get($currentIndex - 1) : null;
        $nextLesson = $currentIndex !== false && $currentIndex < ($allLessons->count() - 1)
            ? $allLessons->get($currentIndex + 1)
            : null;

        // Check if student has started the quiz for this lesson (if quiz exists)
        $hasStartedQuiz = false;
        if ($enrollment && $lesson->quiz) {
            $hasStartedQuiz = QuizAttempt::where('quiz_id', $lesson->quiz->id)
                ->where('enrollment_id', $enrollment->id)
                ->exists();
        }

        // Check if student has review for this course & whether course is completed
        $existingReview = $enrollment?->review;
        $isCourseCompleted = $enrollment
            && $allLessons->count() > 0
            && count($completedLessonIds) >= $allLessons->count();
        $mustSubmitReview = $isCourseCompleted && !$existingReview;

        return view('student.learning.show', compact(
            'course',
            'lesson',
            'enrollment',
            'allLessons',
            'isCompleted',
            'completedLessonIds',
            'previousLesson',
            'nextLesson',
            'existingReview',
            'hasStartedQuiz',
            'isCourseCompleted',
            'mustSubmitReview'
        ));
    }

    /**
     * Mark a lesson as completed and award XP.
     */
    public function complete(Course $course, Lesson $lesson, XpService $xpService): RedirectResponse
    {
        $user = auth()->user();
        $enrollment = $user->enrollments()->where('course_id', $course->id)->firstOrFail();

        if ($lesson->quiz) {
            $hasAttempted = QuizAttempt::where('quiz_id', $lesson->quiz->id)
                ->where('enrollment_id', $enrollment->id)
                ->exists();

            if (!$hasAttempted) {
                return redirect()->route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id])
                    ->with('error', 'Anda harus mengerjakan kuis terlebih dahulu sebelum menandai pelajaran ini selesai.');
            }
        }

        // Record progress in lesson_progress
        $progress = LessonProgress::firstOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        // Award XP (safely prevents duplicate)
        $xpAwarded = $xpService->awardForLesson($user, $lesson, $enrollment);

        // Find next lesson
        $allLessons = $course->chapters()->with('lessons')->get()->flatMap->lessons;
        $currentIndex = $allLessons->search(fn ($item) => $item->id === $lesson->id);
        $nextLesson = $currentIndex !== false && $currentIndex < ($allLessons->count() - 1)
            ? $allLessons->get($currentIndex + 1)
            : null;

        $msg = 'Pelajaran selesai!';
        if ($xpAwarded) {
            $msg .= " Selamat, Anda memperoleh +{$xpAwarded->points} XP! 🎉";
        }

        if ($nextLesson) {
            return redirect()->route('student.courses.learn', ['course' => $course->slug, 'lesson' => $nextLesson->id])
                ->with('success', $msg);
        }

        // If this lesson had a quiz, offer quiz
        if ($lesson->quiz) {
            return redirect()->route('student.quizzes.show', [
                'course' => $course->slug,
                'lesson' => $lesson->id,
                'quiz' => $lesson->quiz->id,
            ])->with('success', $msg . ' Sekarang saatnya menguji kemampuan lewat kuis!');
        }

        return redirect()->route('student.courses.learn', ['course' => $course->slug, 'lesson' => $lesson->id])
            ->with('success', $msg . ' Anda telah menyelesaikan seluruh pelajaran dalam kursus ini!');
    }
}
