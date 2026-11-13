<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function create(Chapter $chapter)
    {
        $chapter->load('course');
        return view('admin.lessons.create', compact('chapter'));
    }

    public function store(Request $request, Chapter $chapter)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'nullable|integer',
            'is_preview' => 'nullable|boolean',
            'body_text' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'video_url' => 'nullable|url|max:255',
        ], [
            'title.required' => 'Judul pelajaran wajib diisi.',
            'video_url.url' => 'Format URL YouTube tidak valid.',
        ]);

        $orderNumber = $validated['order_number'] ?? ($chapter->lessons()->max('order_number') + 1);

        $lesson = $chapter->lessons()->create([
            'title' => $validated['title'],
            'order_number' => $orderNumber,
            'is_preview' => $request->boolean('is_preview'),
        ]);

        $contentOrder = 1;

        // Content 1: Video if provided
        if (!empty($validated['video_url'])) {
            $lesson->contents()->create([
                'content_type' => 'video',
                'video_url' => $validated['video_url'],
                'order_number' => $contentOrder++,
            ]);
        }

        // Content 2: Image if uploaded
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('lessons/images', 'public');
            $lesson->contents()->create([
                'content_type' => 'image',
                'image_path' => $path,
                'order_number' => $contentOrder++,
            ]);
        }

        // Content 3: Text body
        if (!empty($validated['body_text'])) {
            $lesson->contents()->create([
                'content_type' => 'text',
                'body_text' => $validated['body_text'],
                'order_number' => $contentOrder++,
            ]);
        }

        return redirect()->route('admin.courses.manage', $chapter->course->slug)
            ->with('success', 'Pelajaran berhasil dibuat.');
    }

    public function edit(Lesson $lesson)
    {
        $lesson->load(['chapter.course', 'contents']);
        $textContent = $lesson->contents->where('content_type', 'text')->first();
        $videoContent = $lesson->contents->where('content_type', 'video')->first();
        $imageContent = $lesson->contents->where('content_type', 'image')->first();

        return view('admin.lessons.edit', compact('lesson', 'textContent', 'videoContent', 'imageContent'));
    }

    public function update(Request $request, Lesson $lesson)
    {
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

        // Update / create Text content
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
        } elseif ($textContent) {
            $textContent->delete();
        }

        // Update / create Video content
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
        } elseif ($videoContent) {
            $videoContent->delete();
        }

        // Update Image
        if ($request->hasFile('image')) {
            $imageContent = $lesson->contents()->where('content_type', 'image')->first();
            if ($imageContent && Storage::disk('public')->exists($imageContent->image_path)) {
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

        return redirect()->route('admin.courses.manage', $lesson->chapter->course->slug)
            ->with('success', 'Pelajaran berhasil diperbarui.');
    }

    public function destroy(Lesson $lesson)
    {
        $courseSlug = $lesson->chapter->course->slug;
        
        // Remove image files
        foreach ($lesson->contents()->where('content_type', 'image')->get() as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $lesson->delete();

        return redirect()->route('admin.courses.manage', $courseSlug)
            ->with('success', 'Pelajaran berhasil dihapus.');
    }
}
