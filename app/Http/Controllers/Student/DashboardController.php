<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LessonProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        $enrollments = $user->enrollments()
            ->with(['course.category', 'lessonProgress', 'review'])
            ->latest()
            ->get();

        // Jika ada kursus yang sudah 100% selesai tapi belum diberi rating & ulasan, wajib isi dulu
        foreach ($enrollments as $enrollment) {
            if ($enrollment->course && $enrollment->getProgressPercentage() >= 100 && !$enrollment->review) {
                return redirect()->route('student.courses.learn', $enrollment->course)
                    ->with('warning', 'Selamat telah menyelesaikan kursus! Silakan berikan rating dan ulasan terlebih dahulu sebelum kembali ke dashboard.');
            }
        }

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
