<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function manage(Lesson $lesson)
    {
        $lesson->load(['chapter.course', 'quiz.questions.options']);
        $this->authorizeTeacher($lesson->chapter->course);

        $quiz = $lesson->quiz;

        return view('teacher.quizzes.manage', compact('lesson', 'quiz'));
    }

    public function store(Request $request, Lesson $lesson)
    {
        $this->authorizeTeacher($lesson->chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
        ], [
            'title.required' => 'Judul kuis wajib diisi.',
            'passing_score.required' => 'Nilai kelulusan minimal wajib diisi.',
        ]);

        $quiz = $lesson->quiz()->updateOrCreate(
            ['lesson_id' => $lesson->id],
            $validated
        );

        return redirect()->route('teacher.quizzes.manage', $lesson->id)
            ->with('success', 'Data kuis berhasil disimpan.');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $lesson = $quiz->lesson;
        $this->authorizeTeacher($lesson->chapter->course);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_option' => 'required|integer',
        ], [
            'question_text.required' => 'Pertanyaan kuis wajib diisi.',
            'options.required' => 'Pilihan jawaban wajib diisi minimal 2.',
            'options.*.required' => 'Teks pilihan jawaban tidak boleh kosong.',
            'correct_option.required' => 'Tentukan satu pilihan jawaban yang benar.',
        ]);

        $orderNumber = $quiz->questions()->max('order_number') + 1;

        $question = $quiz->questions()->create([
            'question_text' => $validated['question_text'],
            'question_type' => 'multiple_choice',
            'order_number' => $orderNumber,
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            $question->options()->create([
                'option_text' => $optionText,
                'is_correct' => ($index == $validated['correct_option']),
                'order_number' => $index + 1,
            ]);
        }

        return back()->with('success', 'Soal pertanyaan kuis berhasil ditambahkan.');
    }

    public function editQuestion(Question $question)
    {
        $question->load(['quiz.lesson.chapter.course', 'options' => fn($q) => $q->orderBy('order_number')]);
        $lesson = $question->quiz->lesson;
        $this->authorizeTeacher($lesson->chapter->course);

        return view('teacher.quizzes.edit-question', compact('question', 'lesson'));
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $question->load(['quiz.lesson.chapter.course', 'options' => fn($q) => $q->orderBy('order_number')]);
        $lesson = $question->quiz->lesson;
        $this->authorizeTeacher($lesson->chapter->course);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_option' => 'required|integer',
        ], [
            'question_text.required' => 'Pertanyaan kuis wajib diisi.',
            'options.required' => 'Pilihan jawaban wajib diisi minimal 2.',
            'options.*.required' => 'Teks pilihan jawaban tidak boleh kosong.',
            'correct_option.required' => 'Tentukan satu pilihan jawaban yang benar.',
        ]);

        $question->update([
            'question_text' => $validated['question_text'],
        ]);

        $existingOptions = $question->options->values();
        foreach ($validated['options'] as $index => $optionText) {
            $isCorrect = ($index == $validated['correct_option']);
            if (isset($existingOptions[$index])) {
                $existingOptions[$index]->update([
                    'option_text' => $optionText,
                    'is_correct' => $isCorrect,
                    'order_number' => $index + 1,
                ]);
            } else {
                $question->options()->create([
                    'option_text' => $optionText,
                    'is_correct' => $isCorrect,
                    'order_number' => $index + 1,
                ]);
            }
        }

        return redirect()->route('teacher.quizzes.manage', $lesson->id)
            ->with('success', 'Soal pertanyaan kuis berhasil diperbarui.');
    }

    public function destroyQuestion(Question $question)
    {
        $course = $question->quiz->lesson->chapter->course;
        $this->authorizeTeacher($course);

        $question->options()->delete();
        $question->delete();

        return back()->with('success', 'Soal pertanyaan berhasil dihapus.');
    }

    private function authorizeTeacher(Course $course): void
    {
        if ($course->teacher_id && $course->teacher_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
