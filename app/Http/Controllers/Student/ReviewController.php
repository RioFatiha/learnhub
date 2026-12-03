<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $user = Auth::user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->firstOrFail();

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:3|max:1000',
        ], [
            'rating.required' => 'Rating bintang wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.required' => 'Ulasan wajib diisi.',
            'comment.min' => 'Ulasan minimal 3 karakter.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Review::updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'status' => 'approved',
            ]
        );

        return redirect()->route('student.dashboard')
            ->with('success', 'Terima kasih! Rating dan ulasan Anda berhasil dikirim.');
    }
}
