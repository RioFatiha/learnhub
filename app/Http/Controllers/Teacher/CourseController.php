<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $query = $teacher->taughtCourses()->with('category')->withCount(['chapters', 'enrollments']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $courses = $query->latest()->paginate(10);
        $categories = Category::all();

        return view('teacher.courses.index', compact('courses', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('teacher.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255|unique:courses,title',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'status' => 'required|in:draft,published,archived',
            'thumbnail' => 'nullable|image|max:2048',
        ], [
            'category_id.required' => 'Kategori kursus wajib dipilih.',
            'title.required' => 'Judul kursus wajib diisi.',
            'title.unique' => 'Judul kursus sudah ada.',
            'description.required' => 'Deskripsi kursus wajib diisi.',
            'price.required' => 'Harga kursus wajib diisi.',
            'level.required' => 'Tingkat kesulitan wajib dipilih.',
            'status.required' => 'Status kursus wajib dipilih.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        $course = Course::create([
            'teacher_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'level' => $validated['level'],
            'status' => $validated['status'],
            'thumbnail' => $thumbnailPath,
        ]);

        return redirect()->route('teacher.courses.manage', $course->slug)
            ->with('success', 'Kursus berhasil dibuat. Silakan tambahkan bab dan materi pelajaran.');
    }

    public function edit(Course $course)
    {
        $this->authorizeTeacher($course);
        $categories = Category::all();

        return view('teacher.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeTeacher($course);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255|unique:courses,title,' . $course->id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'status' => 'required|in:draft,published,archived',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'level' => $validated['level'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('teacher.courses.index')->with('success', 'Data kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeTeacher($course);

        if ($course->enrollments()->exists()) {
            return back()->with('error', 'Kursus tidak dapat dihapus karena sudah memiliki siswa terdaftar.');
        }

        if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();
        return redirect()->route('teacher.courses.index')->with('success', 'Kursus berhasil dihapus.');
    }

    public function manage(Course $course)
    {
        $this->authorizeTeacher($course);
        $course->load(['chapters.lessons.quiz', 'chapters.lessons.contents']);

        return view('teacher.courses.manage', compact('course'));
    }

    private function authorizeTeacher(Course $course): void
    {
        if ($course->teacher_id && $course->teacher_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengelola kursus ini.');
        }
    }
}
