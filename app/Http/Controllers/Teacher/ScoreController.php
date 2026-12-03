<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $courseIds = $teacher->taughtCourses()->pluck('id');
        $effectiveIds = QuizAttempt::effectiveTeacherAttemptIds($courseIds);

        $query = QuizAttempt::whereIn('id', $effectiveIds)
            ->with(['quiz.lesson.chapter.course', 'enrollment.user']);

        if ($request->filled('course_id')) {
            $query->whereHas('quiz.lesson.chapter.course', function ($q) use ($request) {
                $q->where('id', $request->course_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('enrollment.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $attempts = $query->latest('submitted_at')->paginate(12)->withQueryString();
        $courses = $teacher->taughtCourses()->get();

        return view('teacher.scores.index', compact('attempts', 'courses'));
    }

    public function show(QuizAttempt $attempt)
    {
        $teacher = auth()->user();
        $courseIds = $teacher->taughtCourses()->pluck('id');

        $attempt->load([
            'quiz.lesson.chapter.course',
            'quiz.questions.options',
            'enrollment.user',
            'answers.question.options',
            'answers.selectedOption',
        ]);

        $course = $attempt->quiz->lesson->chapter->course;
        if ($course->teacher_id && $course->teacher_id !== $teacher->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('teacher.scores.show', compact('attempt'));
    }

    public function update(Request $request, QuizAttempt $attempt)
    {
        $teacher = auth()->user();
        $course = $attempt->quiz->lesson->chapter->course;

        if ($course->teacher_id && $course->teacher_id !== $teacher->id) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'score' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:passed,failed',
        ]);

        $attempt->update($validated);

        return back()->with('success', 'Nilai siswa berhasil diperbarui.');
    }
}
