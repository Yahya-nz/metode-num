<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $quiz->title }} - Sedang Mengerjakan</title>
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
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 25px;
            animation: slideDown 0.5s ease-out;
        }

        .quiz-title {
            font-size: 1.8em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }

        .progress-container {
            position: relative;
            height: 8px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 10px;
            transition: width 0.5s ease;
            width: 0%;
        }

        .progress-text {
            text-align: center;
            margin-top: 10px;
            color: #666;
            font-weight: 500;
        }

        .timer {
            text-align: center;
            font-size: 1.5em;
            font-weight: 700;
            color: #667eea;
            margin-top: 10px;
        }

        .timer.warning {
            color: #ff6b6b;
            animation: pulse 1s infinite;
        }

        .question-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            animation: fadeInUp 0.5s ease-out;
            display: none;
        }

        .question-card.active {
            display: block;
        }

        .question-number {
            display: inline-block;
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .question-text {
            font-size: 1.3em;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .answers-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .answer-option {
            position: relative;
        }

        .answer-option input[type="radio"] {
            display: none;
        }

        .answer-label {
            display: block;
            padding: 20px 25px;
            background: #f8f9fa;
            border: 3px solid transparent;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.05em;
            position: relative;
            padding-left: 55px;
        }

        .answer-label:before {
            content: '';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            border: 3px solid #ccc;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .answer-label:hover {
            background: #e8eaf6;
            border-color: #667eea;
        }

        .answer-option input[type="radio"]:checked + .answer-label {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-color: #667eea;
            font-weight: 600;
        }

        .answer-option input[type="radio"]:checked + .answer-label:before {
            border-color: #667eea;
            background: #667eea;
            box-shadow: inset 0 0 0 4px white;
        }

        .navigation {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #666;
        }

        .btn-secondary:hover:not(:disabled) {
            background: #d0d0d0;
            transform: translateY(-2px);
        }

        .btn-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #ffc0cb 0%, #ff69b4 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 105, 180, 0.4);
        }

        .question-nav {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .question-nav-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .question-dots {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .question-dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .question-dot:hover {
            transform: scale(1.1);
        }

        .question-dot.answered {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }

        .question-dot.current {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: scale(1.15);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        @media (max-width: 768px) {
            .question-card {
                padding: 25px;
            }

            .question-text {
                font-size: 1.1em;
            }

            .navigation {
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
        <div class="header">
            <h1 class="quiz-title">{{ $quiz->title }}</h1>
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            <div class="progress-text">
                <span id="progressText">Soal <span id="currentQuestion">1</span> dari {{ $quiz->questions->count() }}</span>
            </div>
            @if($quiz->time_limit)
                <div class="timer" id="timer">
                    ⏱️ <span id="timeDisplay">{{ floor($quiz->time_limit / 60) }}:00</span>
                </div>
            @endif
        </div>

        <div class="question-nav">
            <div class="question-nav-title">Navigasi Soal</div>
            <div class="question-dots" id="questionDots"></div>
        </div>

        <form action="{{ route('quiz.submit', $quiz) }}" method="POST" id="quizForm">
            @csrf

            @foreach($quiz->questions as $index => $question)
                <div class="question-card {{ $index === 0 ? 'active' : '' }}" data-question="{{ $index }}">
                    <span class="question-number">Soal {{ $index + 1 }}</span>
                    <div class="question-text">{{ $question->question_text }}</div>

                    <div class="answers-container">
                        @foreach($question->answers as $answer)
                            <div class="answer-option">
                                <input
                                    type="radio"
                                    id="answer_{{ $answer->id }}"
                                    name="answers[{{ $question->id }}]"
                                    value="{{ $answer->id }}"
                                >
                                <label for="answer_{{ $answer->id }}" class="answer-label">
                                    {{ $answer->answer_text }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="navigation">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="previousQuestion()"
                            id="prevBtn_{{ $index }}"
                            {{ $index === 0 ? 'disabled' : '' }}
                        >
                            ← Sebelumnya
                        </button>

                        @if($index < count($quiz->questions) - 1)
                            <button
                                type="button"
                                class="btn btn-primary"
                                onclick="nextQuestion()"
                            >
                                Selanjutnya →
                            </button>
                        @else
                            <button
                                type="submit"
                                class="btn btn-success"
                                onclick="return confirmSubmit()"
                            >
                                ✓ Selesai & Submit
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </form>
    </div>

    <script>
        let currentQuestionIndex = 0;
        const totalQuestions = {{ $quiz->questions->count() }};
        const timeLimit = {{ $quiz->time_limit ?? 0 }};
        let timeRemaining = timeLimit;

        // Initialize question navigation dots
        function initQuestionDots() {
            const dotsContainer = document.getElementById('questionDots');
            for (let i = 0; i < totalQuestions; i++) {
                const dot = document.createElement('div');
                dot.className = 'question-dot' + (i === 0 ? ' current' : '');
                dot.textContent = i + 1;
                dot.onclick = () => goToQuestion(i);
                dotsContainer.appendChild(dot);
            }
        }

        function goToQuestion(index) {
            const cards = document.querySelectorAll('.question-card');
            cards[currentQuestionIndex].classList.remove('active');
            cards[index].classList.add('active');

            updateQuestionDots(index);
            currentQuestionIndex = index;
            updateProgress();
        }

        function nextQuestion() {
            if (currentQuestionIndex < totalQuestions - 1) {
                goToQuestion(currentQuestionIndex + 1);
            }
        }

        function previousQuestion() {
            if (currentQuestionIndex > 0) {
                goToQuestion(currentQuestionIndex - 1);
            }
        }

        function updateQuestionDots(index) {
            const dots = document.querySelectorAll('.question-dot');
            dots.forEach((dot, i) => {
                dot.classList.remove('current');
                if (i === index) {
                    dot.classList.add('current');
                }

                // Check if question is answered
                const questionCard = document.querySelector(`[data-question="${i}"]`);
                const radioButtons = questionCard.querySelectorAll('input[type="radio"]');
                const isAnswered = Array.from(radioButtons).some(radio => radio.checked);
                if (isAnswered) {
                    dot.classList.add('answered');
                }
            });
        }

        function updateProgress() {
            const progress = ((currentQuestionIndex + 1) / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('currentQuestion').textContent = currentQuestionIndex + 1;
        }

        // Timer functionality
        if (timeLimit > 0) {
            const timerInterval = setInterval(() => {
                timeRemaining--;

                const minutes = Math.floor(timeRemaining / 60);
                const seconds = timeRemaining % 60;
                const timeDisplay = document.getElementById('timeDisplay');
                const timerElement = document.getElementById('timer');

                timeDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

                if (timeRemaining <= 60) {
                    timerElement.classList.add('warning');
                }

                if (timeRemaining <= 0) {
                    clearInterval(timerInterval);
                    alert('Waktu habis! Quiz akan otomatis di-submit.');
                    document.getElementById('quizForm').submit();
                }
            }, 1000);
        }

        function confirmSubmit() {
            const answeredCount = document.querySelectorAll('input[type="radio"]:checked').length;
            const unanswered = totalQuestions - answeredCount;

            if (unanswered > 0) {
                return confirm(`Kamu masih punya ${unanswered} soal yang belum dijawab. Yakin ingin submit?`);
            }

            return confirm('Yakin ingin submit jawaban?');
        }

        // Track answered questions
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', () => {
                updateQuestionDots(currentQuestionIndex);
            });
        });

        // Initialize
        initQuestionDots();
        updateProgress();
    </script>
</body>
</html>
