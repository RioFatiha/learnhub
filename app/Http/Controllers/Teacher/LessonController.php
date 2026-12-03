<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function create(Chapter $chapter)
    {
        $chapter->load('course');
        $this->authorizeTeacher($chapter->course);

        return view('teacher.lessons.create', compact('chapter'));
    }

    public function store(Request $request, Chapter $chapter)
    {
        $this->authorizeTeacher($chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'nullable|integer',
            'is_preview' => 'nullable|boolean',
            'body_text' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url|max:255',
        ], [
            'title.required' => 'Judul pelajaran wajib diisi.',
            'video_url.url' => 'Format URL video tidak valid.',
        ]);

        $orderNumber = $validated['order_number'] ?? ($chapter->lessons()->max('order_number') + 1);

        $lesson = $chapter->lessons()->create([
            'title' => $validated['title'],
            'order_number' => $orderNumber,
            'is_preview' => $request->boolean('is_preview'),
        ]);

        $contentOrder = 1;

        if (!empty($validated['video_url'])) {
            $lesson->contents()->create([
                'content_type' => 'video',
                'video_url' => $validated['video_url'],
                'order_number' => $contentOrder++,
            ]);
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('lessons/images', 'public');
            $lesson->contents()->create([
                'content_type' => 'image',
                'image_path' => $path,
                'order_number' => $contentOrder++,
            ]);
        }

        if (!empty($validated['body_text'])) {
            $lesson->contents()->create([
                'content_type' => 'text',
                'body_text' => $validated['body_text'],
                'order_number' => $contentOrder++,
            ]);
        }

        return redirect()->route('teacher.courses.manage', $chapter->course->slug)
            ->with('success', 'Materi pelajaran berhasil ditambahkan.');
    }

    public function edit(Lesson $lesson)
    {
        $lesson->load(['chapter.course', 'contents']);
        $this->authorizeTeacher($lesson->chapter->course);

        $textContent = $lesson->contents->firstWhere('content_type', 'text');
        $videoContent = $lesson->contents->firstWhere('content_type', 'video');
        $imageContent = $lesson->contents->firstWhere('content_type', 'image');

        return view('teacher.lessons.edit', compact('lesson', 'textContent', 'videoContent', 'imageContent'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->authorizeTeacher($lesson->chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'required|integer',
            'is_preview' => 'nullable|boolean',
            'body_text' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url|max:255',
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'order_number' => $validated['order_number'],
            'is_preview' => $request->boolean('is_preview'),
        ]);

        // Video Content
        $videoContent = $lesson->contents()->where('content_type', 'video')->first();
        if (!empty($validated['video_url'])) {
            if ($videoContent) {
                $videoContent->update(['video_url' => $validated['video_url']]);
            } else {
                $lesson->contents()->create([
                    'content_type' => 'video',
                    'video_url' => $validated['video_url'],
                    'order_number' => 1,
                ]);
            }
        } elseif ($videoContent && empty($validated['video_url'])) {
            $videoContent->delete();
        }

        // Image Content
        $imageContent = $lesson->contents()->where('content_type', 'image')->first();
        if ($request->hasFile('image')) {
            if ($imageContent && $imageContent->image_path && Storage::disk('public')->exists($imageContent->image_path)) {
                Storage::disk('public')->delete($imageContent->image_path);
            }

            $path = $request->file('image')->store('lessons/images', 'public');

            if ($imageContent) {
                $imageContent->update(['image_path' => $path]);
            } else {
                $lesson->contents()->create([
                    'content_type' => 'image',
                    'image_path' => $path,
                    'order_number' => 2,
                ]);
            }
        }

        // Text Content
        $textContent = $lesson->contents()->where('content_type', 'text')->first();
        if (!empty($validated['body_text'])) {
            if ($textContent) {
                $textContent->update(['body_text' => $validated['body_text']]);
            } else {
                $lesson->contents()->create([
                    'content_type' => 'text',
                    'body_text' => $validated['body_text'],
                    'order_number' => 3,
                ]);
            }
        } elseif ($textContent && empty($validated['body_text'])) {
            $textContent->delete();
        }

        return redirect()->route('teacher.courses.manage', $lesson->chapter->course->slug)
            ->with('success', 'Materi pelajaran berhasil diperbarui.');
    }

    public function destroy(Lesson $lesson)
    {
        $course = $lesson->chapter->course;
        $this->authorizeTeacher($course);

        foreach ($lesson->contents as $content) {
            if ($content->content_type === 'image' && $content->image_path && Storage::disk('public')->exists($content->image_path)) {
                Storage::disk('public')->delete($content->image_path);
            }
            $content->delete();
        }

        $lesson->delete();

        return redirect()->route('teacher.courses.manage', $course->slug)
            ->with('success', 'Pelajaran berhasil dihapus.');
    }

    private function authorizeTeacher(Course $course): void
    {
        if ($course->teacher_id && $course->teacher_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
