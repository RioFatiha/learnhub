<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Lesson;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalCourses = Course::count();
        $totalCategories = Category::count();
        $totalLessons = Lesson::count();

        $totalRevenue = Order::where('status', 'approved')->sum('total_amount');
        $pendingPaymentsCount = Order::whereIn('status', ['pending', 'waiting_verification'])->count();

        $recentOrders = Order::with(['user', 'orderItems.course', 'payment'])
            ->latest()
            ->take(6)
            ->get();

        $recentCourses = Course::with('category')
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalCategories',
            'totalLessons',
            'totalRevenue',
            'pendingPaymentsCount',
            'recentOrders',
            'recentCourses'
        ));
    }
}
