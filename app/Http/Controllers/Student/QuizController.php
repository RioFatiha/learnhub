<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Services\XpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    /**
     * Display the quiz questions and choices for student.
     */
    public function show(Course $course, Lesson $lesson, Quiz $quiz): View|RedirectResponse
    {
        $user = auth()->user();
        $enrollment = $user->enrollments()->where('course_id', $course->id)->first();

        if (!$enrollment) {
            return redirect()->route('student.checkout', $course)
                ->with('error', 'Anda harus terdaftar di kursus ini untuk mengikuti kuis.');
        }

        $quiz->load(['questions.options']);

        // Previous attempts
        $previousAttempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('enrollment_id', $enrollment->id)
            ->latest()
            ->get();

        return view('student.quiz.show', compact('course', 'lesson', 'quiz', 'previousAttempts'));
    }

    /**
     * Submit and evaluate the quiz on the server side.
     */
    public function submit(Course $course, Lesson $lesson, Quiz $quiz, Request $request, XpService $xpService): RedirectResponse
    {
        $user = auth()->user();
        $enrollment = $user->enrollments()->where('course_id', $course->id)->firstOrFail();

        $quiz->load(['questions.options']);
        $submittedAnswers = $request->input('answers', []);

        $totalQuestions = $quiz->questions->count();
        if ($totalQuestions === 0) {
            return back()->with('error', 'Kuis ini belum memiliki pertanyaan.');
        }

        $correctCount = 0;
        $attemptAnswers = [];

        // Server-side scoring: check each question
        foreach ($quiz->questions as $question) {
            $selectedOptionId = $submittedAnswers[$question->id] ?? null;

            $isCorrect = false;
            if ($selectedOptionId) {
                $option = QuestionOption::where('id', $selectedOptionId)
                    ->where('question_id', $question->id)
                    ->first();

                if ($option && $option->is_correct) {
                    $correctCount++;
                    $isCorrect = true;
                }
            }

            $attemptAnswers[] = [
                'question_id' => $question->id,
                'selected_option_id' => $selectedOptionId,
            ];
        }

        $score = round(($correctCount / $totalQuestions) * 100, 2);
        $status = ($score >= $quiz->passing_score) ? 'passed' : 'failed';

        // Save Attempt & Answers in DB transaction
        $attempt = DB::transaction(function () use ($quiz, $enrollment, $score, $status, $attemptAnswers) {
            $attemptRecord = QuizAttempt::create([
                'quiz_id' => $quiz->id,
                'enrollment_id' => $enrollment->id,
                'score' => $score,
                'status' => $status,
                'submitted_at' => now(),
            ]);

            foreach ($attemptAnswers as $ans) {
                QuizAnswer::create([
                    'attempt_id' => $attemptRecord->id,
                    'question_id' => $ans['question_id'],
                    'selected_option_id' => $ans['selected_option_id'],
                ]);
            }

            return $attemptRecord;
        });

        // If passed, award XP (idempotently)
        $xpAwarded = null;
        if ($status === 'passed') {
            $xpAwarded = $xpService->awardForQuiz($user, $quiz, $enrollment);
        }

        $redirect = redirect()->route('student.quizzes.result', [
            'course' => $course->slug,
            'lesson' => $lesson->id,
            'quiz' => $quiz->id,
            'attempt' => $attempt->id,
        ]);

        if ($status === 'passed') {
            $msg = "Selamat, Anda dinyatakan LULUS kuis dengan nilai {$score}%!";
            if ($xpAwarded) {
                $msg .= " Anda mendapatkan +{$xpAwarded->points} XP! 🎯";
            }
            return $redirect->with('success', $msg);
        }

        return $redirect->with('error', "Nilai Anda {$score}%. Belum mencapai nilai kelulusan minimum ({$quiz->passing_score}%). Jangan menyerah, coba lagi!");
    }

    /**
     * Display the quiz result page.
     */
    public function result(Course $course, Lesson $lesson, Quiz $quiz, QuizAttempt $attempt): View
    {
        $user = auth()->user();
        $enrollment = $user->enrollments()->where('course_id', $course->id)->firstOrFail();

        if ($attempt->enrollment_id !== $enrollment->id || $attempt->quiz_id !== $quiz->id) {
            abort(403);
        }

        $attempt->load(['answers.question.options', 'answers.selectedOption']);

        return view('student.quiz.result', compact('course', 'lesson', 'quiz', 'attempt'));
    }
}
