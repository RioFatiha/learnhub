<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class GamificationController extends Controller
{
    /**
     * Display student XP, level progress, and transaction history.
     */
    public function index(): View
    {
        $user = auth()->user();

        $totalXp = $user->getTotalXp();
        $level = $user->getLevel();
        $levelName = $user->getLevelName();
        $levelProgress = $user->getXpForNextLevel();

        $transactions = $user->xpTransactions()
            ->with('enrollment.course')
            ->latest()
            ->paginate(12);

        // Level tiers reference from specifications
        $tiers = [
            ['level' => 1, 'name' => 'Level 1: Novice', 'range' => '0 – 99 XP', 'badge' => 'Pemula', 'color' => 'text-blue-400'],
            ['level' => 2, 'name' => 'Level 2: Apprentice', 'range' => '100 – 249 XP', 'badge' => 'Menengah', 'color' => 'text-emerald-400'],
            ['level' => 3, 'name' => 'Level 3: Specialist', 'range' => '250 – 499 XP', 'badge' => 'Spesialis', 'color' => 'text-purple-400'],
            ['level' => 4, 'name' => 'Level 4: Expert', 'range' => '500 – 799 XP', 'badge' => 'Ahli', 'color' => 'text-amber-400'],
            ['level' => 5, 'name' => 'Level 5: Master', 'range' => '800+ XP', 'badge' => 'Master', 'color' => 'text-red-400'],
        ];

        return view('student.gamification.index', compact(
            'totalXp',
            'level',
            'levelName',
            'levelProgress',
            'transactions',
            'tiers'
        ));
    }
}
