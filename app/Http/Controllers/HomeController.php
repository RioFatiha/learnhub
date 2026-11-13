<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount(['courses' => function ($query) {
            $query->where('status', 'published');
        }])->get();

        $featuredCourses = Course::where('status', 'published')
            ->with(['category'])
            ->withCount('enrollments')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'courses' => Course::where('status', 'published')->count(),
            'students' => User::where('role', 'student')->count(),
            'lessons' => Lesson::count(),
        ];

        return view('home', compact('categories', 'featuredCourses', 'stats'));
    }
}
