<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $quiz->title }} - Quiz Metode Numerik</title>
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

        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            animation: fadeInDown 0.6s ease-out;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 25px;
            animation: scaleIn 0.5s ease-out;
        }

        .quiz-info {
            margin-bottom: 30px;
        }

        .quiz-description {
            color: #666;
            font-size: 1.1em;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .info-label {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 1.8em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 15px 40px;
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
            width: 100%;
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

        .leaderboard {
            margin-top: 30px;
        }

        .leaderboard-title {
            font-size: 1.8em;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
        }

        .leaderboard-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .leaderboard-row {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            transition: all 0.3s ease;
        }

        .leaderboard-row:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .leaderboard-row.top-1 {
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
        }

        .leaderboard-row.top-2 {
            background: linear-gradient(135deg, #C0C0C0 0%, #A9A9A9 100%);
        }

        .leaderboard-row.top-3 {
            background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%);
        }

        .leaderboard-row td {
            padding: 15px;
        }

        .leaderboard-row td:first-child {
            border-radius: 10px 0 0 10px;
            font-weight: 700;
            font-size: 1.2em;
            text-align: center;
            width: 60px;
        }

        .leaderboard-row td:last-child {
            border-radius: 0 10px 10px 0;
            text-align: right;
            font-weight: 600;
        }

        .score-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
        }

        .empty-leaderboard {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 30px;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2em;
            }

            .card {
                padding: 25px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $quiz->title }}</h1>
        </div>

        <div class="nav-buttons">
            <a href="{{ route('quiz.index') }}" class="btn btn-secondary">← Kembali ke Daftar Quiz</a>
        </div>

        <div class="card">
            <div class="quiz-info">
                @if($quiz->description)
                    <p class="quiz-description">{{ $quiz->description }}</p>
                @endif

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Jumlah Soal</div>
                        <div class="info-value">{{ $quiz->questions->count() }}</div>
                    </div>

                    @if($quiz->time_limit)
                        <div class="info-item">
                            <div class="info-label">Waktu</div>
                            <div class="info-value">{{ floor($quiz->time_limit / 60) }}<span style="font-size: 0.6em;"> menit</span></div>
                        </div>
                    @endif

                    <div class="info-item">
                        <div class="info-label">Passing Score</div>
                        <div class="info-value">{{ $quiz->passing_score }}<span style="font-size: 0.6em;">%</span></div>
                    </div>
                </div>

                <form action="{{ route('quiz.start', $quiz) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="participant_name">Masukkan Nama Kamu</label>
                        <input
                            type="text"
                            class="form-input"
                            id="participant_name"
                            name="participant_name"
                            placeholder="Contoh: Budi Santoso"
                            required
                            autofocus
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        🚀 Mulai Quiz Sekarang!
                    </button>
                </form>
            </div>
        </div>

        @if($topScores->count() > 0)
            <div class="card leaderboard">
                <h2 class="leaderboard-title">🏆 Leaderboard</h2>
                <table class="leaderboard-table">
                    <tbody>
                        @foreach($topScores as $index => $attempt)
                            <tr class="leaderboard-row {{ $index === 0 ? 'top-1' : ($index === 1 ? 'top-2' : ($index === 2 ? 'top-3' : '')) }}">
                                <td>
                                    @if($index === 0) 🥇
                                    @elseif($index === 1) 🥈
                                    @elseif($index === 2) 🥉
                                    @else #{{ $index + 1 }}
                                    @endif
                                </td>
                                <td>{{ $attempt->participant_name }}</td>
                                <td>
                                    <span class="score-badge">{{ number_format($attempt->score_percentage, 1) }}%</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card">
                <div class="empty-leaderboard">
                    Belum ada yang mengikuti quiz ini. Jadilah yang pertama! 🎯
                </div>
            </div>
        @endif
    </div>
</body>
</html>
