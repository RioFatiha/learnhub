<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $this->authorizeTeacher($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'nullable|integer',
        ], [
            'title.required' => 'Judul bab wajib diisi.',
        ]);

        $orderNumber = $validated['order_number'] ?? ($course->chapters()->max('order_number') + 1);

        $course->chapters()->create([
            'title' => $validated['title'],
            'order_number' => $orderNumber,
        ]);

        return back()->with('success', 'Bab baru berhasil ditambahkan.');
    }

    public function update(Request $request, Chapter $chapter)
    {
        $this->authorizeTeacher($chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'required|integer',
        ]);

        $chapter->update($validated);

        return back()->with('success', 'Bab berhasil diperbarui.');
    }

    public function destroy(Chapter $chapter)
    {
        $this->authorizeTeacher($chapter->course);

        $chapter->delete();
        return back()->with('success', 'Bab dan seluruh materinya berhasil dihapus.');
    }

    private function authorizeTeacher(Course $course): void
    {
        if ($course->teacher_id && $course->teacher_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
