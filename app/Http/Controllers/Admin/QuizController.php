<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $quiz = $lesson->quiz;

        return view('admin.quizzes.manage', compact('lesson', 'quiz'));
    }

    public function store(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
        ], [
            'title.required' => 'Judul kuis wajib diisi.',
            'passing_score.required' => 'Nilai kelulusan wajib diisi.',
        ]);

        $quiz = $lesson->quiz()->updateOrCreate(
            ['lesson_id' => $lesson->id],
            $validated
        );

        return redirect()->route('admin.quizzes.manage', $lesson->id)
            ->with('success', 'Data kuis berhasil disimpan.');
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_option' => 'required|integer',
        ], [
            'question_text.required' => 'Pertanyaan wajib diisi.',
            'options.required' => 'Pilihan jawaban wajib diisi minimal 2.',
            'options.*.required' => 'Setiap teks pilihan jawaban tidak boleh kosong.',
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

        return back()->with('success', 'Soal pertanyaan berhasil ditambahkan.');
    }

    public function destroyQuestion(Question $question)
    {
        $question->delete();
        return back()->with('success', 'Soal berhasil dihapus.');
    }
}
