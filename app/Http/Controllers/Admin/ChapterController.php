<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    public function store(Request $request, Course $course)
    {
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
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'required|integer',
        ]);

        $chapter->update($validated);

        return back()->with('success', 'Bab berhasil diperbarui.');
    }

    public function destroy(Chapter $chapter)
    {
        $chapter->delete();
        return back()->with('success', 'Bab dan seluruh pelajarannya berhasil dihapus.');
    }
}
