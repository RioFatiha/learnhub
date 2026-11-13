<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display enrolled courses for the student.
     */
    public function index(): View
    {
        $enrollments = auth()->user()->enrollments()
            ->with(['course.category', 'course.chapters.lessons', 'lessonProgress'])
            ->latest()
            ->paginate(9);

        return view('student.courses.index', compact('enrollments'));
    }
}
