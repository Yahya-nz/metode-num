<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('is_active', true)
            ->withCount('questions')
            ->get();

        return view('quiz.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        if (!$quiz->is_active) {
            return redirect()->route('quiz.index')->with('error', 'Quiz ini tidak aktif.');
        }

        $quiz->load('questions.answers');
        $topScores = $quiz->attempts()
            ->orderBy('score_percentage', 'desc')
            ->limit(10)
            ->get();

        return view('quiz.show', compact('quiz', 'topScores'));
    }

    public function start(Request $request, Quiz $quiz)
    {
        $request->validate([
            'participant_name' => 'required|string|max:255',
        ]);

        if (!$quiz->is_active) {
            return redirect()->route('quiz.index')->with('error', 'Quiz ini tidak aktif.');
        }

        $quiz->load('questions.answers');

        session([
            'quiz_attempt' => [
                'quiz_id' => $quiz->id,
                'participant_name' => $request->participant_name,
                'started_at' => now(),
            ]
        ]);

        return view('quiz.take', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $request->validate([
            'answers' => 'required|array',
        ]);

        $quizAttempt = session('quiz_attempt');

        if (!$quizAttempt || $quizAttempt['quiz_id'] != $quiz->id) {
            return redirect()->route('quiz.index')->with('error', 'Sesi quiz tidak valid.');
        }

        $quiz->load('questions.correctAnswer');

        $score = 0;
        $totalPoints = 0;
        $correctAnswers = 0;
        $totalQuestions = $quiz->questions->count();
        $userAnswers = [];

        foreach ($quiz->questions as $question) {
            $totalPoints += $question->points;
            $userAnswerId = $request->answers[$question->id] ?? null;

            $userAnswers[$question->id] = $userAnswerId;

            if ($question->correctAnswer && $userAnswerId == $question->correctAnswer->id) {
                $score += $question->points;
                $correctAnswers++;
            }
        }

        $startedAt = Carbon::parse($quizAttempt['started_at']);
        $timeTaken = now()->diffInSeconds($startedAt);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'participant_name' => $quizAttempt['participant_name'],
            'score' => $score,
            'total_points' => $totalPoints,
            'correct_answers' => $correctAnswers,
            'total_questions' => $totalQuestions,
            'answers' => $userAnswers,
            'started_at' => $startedAt,
            'completed_at' => now(),
            'time_taken' => $timeTaken,
        ]);

        session()->forget('quiz_attempt');

        return redirect()->route('quiz.result', $attempt);
    }

    public function result(QuizAttempt $attempt)
    {
        $attempt->load('quiz.questions.answers');

        return view('quiz.result', compact('attempt'));
    }
}
