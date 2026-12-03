<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $courseIds = $teacher->taughtCourses()->pluck('id');

        $query = User::where('role', 'student')
            ->whereHas('enrollments', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
            ->with(['enrollments' => function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds)->with('course');
            }]);

        if ($request->filled('course_id')) {
            $courseId = $request->course_id;
            $query->whereHas('enrollments', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        $courses = $teacher->taughtCourses()->get();

        return view('teacher.students.index', compact('students', 'courses'));
    }

    public function show(User $student)
    {
        if ($student->role !== 'student') {
            abort(404);
        }

        $teacher = auth()->user();
        $courseIds = $teacher->taughtCourses()->pluck('id');

        // Verify student is enrolled in at least one course taught by this teacher
        $enrollments = $student->enrollments()
            ->whereIn('course_id', $courseIds)
            ->with(['course.category', 'lessonProgress'])
            ->get();

        if ($enrollments->isEmpty()) {
            abort(403, 'Siswa ini tidak terdaftar di salah satu kursus Anda.');
        }

        $quizAttempts = $student->quizAttempts()
            ->whereHas('quiz.lesson.chapter.course', function ($q) use ($courseIds) {
                $q->whereIn('id', $courseIds);
            })
            ->with(['quiz.lesson.chapter.course'])
            ->latest('submitted_at')
            ->get();

        return view('teacher.students.show', compact('student', 'enrollments', 'quizAttempts'));
    }
}
