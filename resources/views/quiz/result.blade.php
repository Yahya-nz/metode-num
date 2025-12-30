<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Quiz - {{ $attempt->quiz->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .result-header {
            text-align: center;
            margin-bottom: 30px;
            animation: zoomIn 0.6s ease-out;
        }

        .result-status {
            font-size: 4em;
            margin-bottom: 10px;
            animation: bounce 1s ease-out;
        }

        .result-title {
            font-size: 2.5em;
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }

        .result-subtitle {
            font-size: 1.2em;
            color: rgba(255,255,255,0.9);
        }

        .score-card {
            background: white;
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            margin-bottom: 30px;
            text-align: center;
            animation: slideUp 0.8s ease-out;
        }

        .score-circle {
            width: 200px;
            height: 200px;
            margin: 0 auto 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            animation: scaleIn 1s ease-out;
        }

        .score-circle.passed {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .score-circle.failed {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        }

        .score-number {
            font-size: 3.5em;
            font-weight: 700;
            color: white;
        }

        .score-label {
            font-size: 1em;
            color: rgba(255,255,255,0.9);
            margin-top: 5px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .stat-item {
            text-align: center;
            padding: 25px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            animation: fadeIn 1s ease-out backwards;
        }

        .stat-item:nth-child(1) { animation-delay: 0.2s; }
        .stat-item:nth-child(2) { animation-delay: 0.3s; }
        .stat-item:nth-child(3) { animation-delay: 0.4s; }
        .stat-item:nth-child(4) { animation-delay: 0.5s; }

        .stat-value {
            font-size: 2em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #666;
            margin-top: 8px;
            font-size: 0.95em;
        }

        .review-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            animation: slideUp 1s ease-out;
        }

        .review-title {
            font-size: 1.8em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 30px;
        }

        .question-review {
            margin-bottom: 35px;
            padding: 25px;
            border-radius: 15px;
            background: #f8f9fa;
        }

        .question-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .question-status {
            font-size: 2em;
        }

        .question-text {
            font-size: 1.15em;
            font-weight: 600;
            color: #333;
            flex: 1;
        }

        .answer-item {
            padding: 15px 20px;
            margin: 10px 0;
            border-radius: 10px;
            border-left: 4px solid transparent;
        }

        .answer-item.correct {
            background: #d4edda;
            border-left-color: #28a745;
        }

        .answer-item.wrong {
            background: #f8d7da;
            border-left-color: #dc3545;
        }

        .answer-item.neutral {
            background: #e2e3e5;
        }

        .answer-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 600;
            margin-left: 10px;
        }

        .badge-correct {
            background: #28a745;
            color: white;
        }

        .badge-your-answer {
            background: #667eea;
            color: white;
        }

        .actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 35px;
            border: none;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ffc0cb 0%, #ff69b4 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 105, 180, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @media (max-width: 768px) {
            .score-card {
                padding: 30px 20px;
            }

            .score-circle {
                width: 160px;
                height: 160px;
            }

            .score-number {
                font-size: 2.5em;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .review-card {
                padding: 25px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="result-header">
            <div class="result-status">
                @if($attempt->isPassed())
                    🎉
                @else
                    💪
                @endif
            </div>
            <h1 class="result-title">
                @if($attempt->isPassed())
                    Selamat, {{ $attempt->participant_name }}!
                @else
                    Semangat, {{ $attempt->participant_name }}!
                @endif
            </h1>
            <p class="result-subtitle">{{ $attempt->quiz->title }}</p>
        </div>

        <div class="score-card">
            <div class="score-circle {{ $attempt->isPassed() ? 'passed' : 'failed' }}">
                <div class="score-number">{{ number_format($attempt->score_percentage, 1) }}%</div>
                <div class="score-label">Skor Akhir</div>
            </div>

            <h2 style="font-size: 1.5em; color: #333; margin-bottom: 10px;">
                @if($attempt->isPassed())
                    ✅ Kamu Lulus!
                @else
                    📚 Terus Belajar!
                @endif
            </h2>
            <p style="color: #666; font-size: 1.1em;">
                @if($attempt->isPassed())
                    Hebat! Kamu melampaui passing score {{ $attempt->quiz->passing_score }}%
                @else
                    Passing score: {{ $attempt->quiz->passing_score }}%. Kamu bisa coba lagi!
                @endif
            </p>

            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">{{ $attempt->correct_answers }}</div>
                    <div class="stat-label">Jawaban Benar</div>
                </div>

                <div class="stat-item">
                    <div class="stat-value">{{ $attempt->total_questions - $attempt->correct_answers }}</div>
                    <div class="stat-label">Jawaban Salah</div>
                </div>

                <div class="stat-item">
                    <div class="stat-value">{{ $attempt->score }}/{{ $attempt->total_points }}</div>
                    <div class="stat-label">Total Poin</div>
                </div>

                <div class="stat-item">
                    <div class="stat-value">{{ gmdate('i:s', $attempt->time_taken) }}</div>
                    <div class="stat-label">Waktu Pengerjaan</div>
                </div>
            </div>
        </div>

        <div class="review-card">
            <h2 class="review-title">📝 Review Jawaban</h2>

            @foreach($attempt->quiz->questions as $index => $question)
                @php
                    $userAnswerId = $attempt->answers[$question->id] ?? null;
                    $correctAnswer = $question->correctAnswer;
                    $isCorrect = $userAnswerId == $correctAnswer->id;
                @endphp

                <div class="question-review">
                    <div class="question-header">
                        <span class="question-status">{{ $isCorrect ? '✅' : '❌' }}</span>
                        <div class="question-text">
                            {{ $index + 1 }}. {{ $question->question_text }}
                        </div>
                    </div>

                    @foreach($question->answers as $answer)
                        @php
                            $isUserAnswer = $userAnswerId == $answer->id;
                            $isCorrectAnswer = $answer->is_correct;

                            if ($isCorrectAnswer) {
                                $class = 'correct';
                            } elseif ($isUserAnswer && !$isCorrectAnswer) {
                                $class = 'wrong';
                            } else {
                                $class = 'neutral';
                            }
                        @endphp

                        <div class="answer-item {{ $class }}">
                            {{ $answer->answer_text }}

                            @if($isCorrectAnswer)
                                <span class="answer-badge badge-correct">✓ Jawaban Benar</span>
                            @endif

                            @if($isUserAnswer)
                                <span class="answer-badge badge-your-answer">Jawaban Kamu</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="actions">
            <a href="{{ route('quiz.show', $attempt->quiz) }}" class="btn btn-primary">
                🔄 Coba Lagi
            </a>
            <a href="{{ route('quiz.index') }}" class="btn btn-secondary">
                📚 Quiz Lainnya
            </a>
            <a href="{{ route('home') }}" class="btn btn-secondary">
                🏠 Kembali ke Home
            </a>
        </div>
    </div>

    <script>
        // Confetti effect if passed
        @if($attempt->isPassed())
            const colors = ['#667eea', '#764ba2', '#ffc0cb', '#ff69b4', '#11998e', '#38ef7d'];
            const confettiCount = 50;

            for (let i = 0; i < confettiCount; i++) {
                setTimeout(() => {
                    createConfetti();
                }, i * 50);
            }

            function createConfetti() {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.width = '10px';
                confetti.style.height = '10px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.top = '-10px';
                confetti.style.borderRadius = '50%';
                confetti.style.opacity = '1';
                confetti.style.pointerEvents = 'none';
                confetti.style.zIndex = '9999';

                document.body.appendChild(confetti);

                const animation = confetti.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                    { transform: `translateY(${window.innerHeight + 10}px) rotate(${360 * (Math.random() > 0.5 ? 1 : -1)}deg)`, opacity: 0 }
                ], {
                    duration: 2000 + Math.random() * 1000,
                    easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
                });

                animation.onfinish = () => confetti.remove();
            }
        @endif
    </script>
</body>
</html>
