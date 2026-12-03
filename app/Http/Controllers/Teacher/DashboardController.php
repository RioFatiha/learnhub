<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        $courseIds = $teacher->taughtCourses()->pluck('id');

        $coursesCount = $courseIds->count();
        $totalStudents = Enrollment::whereIn('course_id', $courseIds)
            ->distinct('user_id')
            ->count('user_id');

        $totalLessons = Lesson::whereHas('chapter.course', function ($q) use ($courseIds) {
            $q->whereIn('id', $courseIds);
        })->count();

        $effectiveAttemptIds = QuizAttempt::effectiveTeacherAttemptIds($courseIds);

        $quizAttemptsQuery = QuizAttempt::whereIn('id', $effectiveAttemptIds);

        $totalQuizAttempts = $quizAttemptsQuery->count();
        $averageQuizScore = $totalQuizAttempts > 0 ? round($quizAttemptsQuery->avg('score'), 1) : 0;

        $recentCourses = $teacher->taughtCourses()
            ->with('category')
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        $recentAttempts = QuizAttempt::whereIn('id', $effectiveAttemptIds)
            ->with(['enrollment.user', 'quiz.lesson.chapter.course'])
            ->latest('submitted_at')
            ->take(6)
            ->get();

        return view('teacher.dashboard', compact(
            'coursesCount',
            'totalStudents',
            'totalLessons',
            'totalQuizAttempts',
            'averageQuizScore',
            'recentCourses',
            'recentAttempts'
        ));
    }
}
