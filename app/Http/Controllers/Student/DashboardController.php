<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LessonProgress;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $enrollments = $user->enrollments()
            ->with(['course.category', 'lessonProgress'])
            ->latest()
            ->get();

        $totalXp = $user->getTotalXp();
        $level = $user->getLevel();
        $levelProgress = $user->getXpForNextLevel();

        $completedLessonsCount = LessonProgress::whereHas('enrollment', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();

        $recentActivities = $user->xpTransactions()
            ->latest()
            ->take(6)
            ->get();

        return view('student.dashboard', compact(
            'enrollments',
            'totalXp',
            'level',
            'levelProgress',
            'completedLessonsCount',
            'recentActivities'
        ));
    }
}
