<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display a listing of courses with filters.
     */
    public function index(Request $request): View
    {
        $categories = Category::all();

        $query = Course::where('status', 'published')
            ->with(['category'])
            ->withCount(['lessons', 'enrollments']);

        // Search term
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Level filter
        if ($level = $request->input('level')) {
            $query->where('level', $level);
        }

        // Sorting
        $sort = $request->input('sort', 'terbaru');
        match ($sort) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'populer' => $query->orderBy('enrollments_count', 'desc'),
            default => $query->latest(),
        };

        $courses = $query->paginate(9)->withQueryString();

        return view('courses.index', compact('courses', 'categories'));
    }

    /**
     * Display the specified course detail page.
     */
    public function show(Course $course): View
    {
        // Only allow published courses or allow admin to preview
        if ($course->status !== 'published' && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $course->load([
            'category',
            'chapters' => function ($query) {
                $query->orderBy('order_number')->with(['lessons' => function ($q) {
                    $q->orderBy('order_number')->with('quiz');
                }]);
            },
            'reviews' => function ($query) {
                $query->where('status', 'approved')
                    ->with('enrollment.user')
                    ->latest();
            },
        ]);

        $isEnrolled = false;
        $pendingOrder = null;

        if (auth()->check()) {
            $user = auth()->user();
            $isEnrolled = $user->isEnrolledIn($course->id);

            if (!$isEnrolled) {
                $pendingOrder = Order::where('user_id', $user->id)
                    ->whereIn('status', ['pending', 'waiting_verification'])
                    ->whereHas('orderItems', function ($q) use ($course) {
                        $q->where('course_id', $course->id);
                    })
                    ->latest()
                    ->first();
            }
        }

        $totalLessons = $course->chapters->flatMap->lessons->count();
        $totalQuizzes = $course->chapters->flatMap->lessons->whereNotNull('quiz')->count();

        return view('courses.show', compact('course', 'isEnrolled', 'pendingOrder', 'totalLessons', 'totalQuizzes'));
    }
}
