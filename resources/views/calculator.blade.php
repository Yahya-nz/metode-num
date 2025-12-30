<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Metode Numerik - Euler & Runge-Kutta</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Chart.js untuk membuat grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Reset dan Base Styles */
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

        /* Container utama */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            color: #666;
            font-size: 1.1em;
        }

        .student-info {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ffc0cb;
            color: #764ba2;
            font-weight: 500;
        }

        /* Card untuk form input */
        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }

        .card h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
            font-weight: 600;
        }

        /* Form styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 1em;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Grid layout untuk input */
        .input-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        /* Button styles */
        .btn {
            background: linear-gradient(135deg, #ffc0cb 0%, #ff69b4 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            width: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.4);
        }

        /* Quiz button */
        .quiz-btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 45px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1.15em;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            animation: pulse-quiz 2s infinite;
        }

        .quiz-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
        }

        @keyframes pulse-quiz {
            0%, 100% {
                box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            }
            50% {
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
            }
        }

        /* Info box untuk contoh penggunaan */
        .info-box {
            background: linear-gradient(135deg, #e0f7fa 0%, #b9f6ca 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            border-left: 5px solid #00bcd4;
        }

        .info-box h3 {
            color: #00838f;
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .info-box p {
            color: #00695c;
            line-height: 1.6;
        }

        .info-box code {
            background: white;
            padding: 2px 8px;
            border-radius: 5px;
            color: #d81b60;
            font-weight: 600;
        }

        /* Results section */
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .result-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .result-card h3 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.5em;
            font-weight: 600;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background: linear-gradient(135deg, #ffc0cb 0%, #ff69b4 100%);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }

        table tr:hover {
            background: #f5f5f5;
        }

        /* Chart container */
        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }

        .chart-container h3 {
            color: #667eea;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.5em;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }

            .results-grid {
                grid-template-columns: 1fr;
            }

            .input-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Loading animation */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .loading.active {
            display: block;
        }

        /* Method badge */
        .method-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .euler-badge {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
            color: #006064;
        }

        .rk-badge {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #880e4f;
        }

        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: all 0.3s;
            opacity: 0;
            pointer-events: none;
        }

        .scroll-top.active {
            opacity: 1;
            pointer-events: all;
        }

        .scroll-top:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Scroll to top button -->
    <div class="scroll-top" id="scrollTop">^</div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Kalkulator Metode Numerik</h1>
            <p>Penyelesaian Persamaan Diferensial Biasa (ODE)</p>
            <div class="student-info">
                <p>Zahwa Ramaningtiyas | 202410715244</p>
            </div>
        </div>

        <!-- Navigation to Quiz -->
        <div style="text-align: center; margin-bottom: 30px;">
            <a href="{{ route('quiz.index') }}" class="quiz-btn">
                🎯 Uji Pengetahuanmu dengan Quiz!
            </a>
        </div>

        <!-- Form Input -->
        <div class="card">
            <h2>Input Parameter</h2>
            
            <!-- Info box dengan contoh penggunaan -->
            <div class="info-box">
                <h3>Cara Penggunaan</h3>
                <p><strong>Contoh fungsi yang bisa diinput:</strong></p>
                <p>- <code>x + y</code> untuk dy/dx = x + y</p>
                <p>- <code>x*x + y</code> untuk dy/dx = x² + y</p>
                <p>- <code>sin(x) + y</code> untuk dy/dx = sin(x) + y</p>
                <p>- <code>x - y</code> untuk dy/dx = x - y</p>
            </div>

            <form action="{{ route('calculate') }}" method="POST">
                @csrf <!-- Token keamanan Laravel -->
                
                <!-- Input fungsi -->
                <div class="form-group">
                    <label for="function">Fungsi dy/dx = f(x, y)</label>
                    <input type="text" 
                           name="function" 
                           id="function" 
                           value="{{ old('function', $inputs['function'] ?? 'x + y') }}" 
                           placeholder="Contoh: x + y"
                           required>
                </div>

                <!-- Grid input untuk nilai-nilai numerik -->
                <div class="input-grid">
                    <div class="form-group">
                        <label for="x0">Nilai Awal x₀</label>
                        <input type="number" 
                               name="x0" 
                               id="x0" 
                               step="any" 
                               value="{{ old('x0', $inputs['x0'] ?? '0') }}" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="y0">Nilai Awal y₀</label>
                        <input type="number" 
                               name="y0" 
                               id="y0" 
                               step="any" 
                               value="{{ old('y0', $inputs['y0'] ?? '1') }}" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="h">Step Size (h)</label>
                        <input type="number" 
                               name="h" 
                               id="h" 
                               step="any" 
                               value="{{ old('h', $inputs['h'] ?? '0.1') }}" 
                               min="0.001" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="xn">Nilai Akhir xₙ</label>
                        <input type="number" 
                               name="xn" 
                               id="xn" 
                               step="any" 
                               value="{{ old('xn', $inputs['xn'] ?? '1') }}" 
                               required>
                    </div>
                </div>

                <button type="submit" class="btn">Hitung Sekarang</button>
            </form>
        </div>

        <!-- Hasil Perhitungan  -->
        @if(isset($eulerResults) && isset($rungeKuttaResults))
        
        <!-- Grafik Perbandingan -->
        <div class="chart-container">
            <h3>Grafik Perbandingan Metode Euler vs Runge-Kutta</h3>
            <canvas id="comparisonChart"></canvas>
        </div>

        <!-- Tabel Hasil -->
        <div class="results-grid">
            <!-- Hasil Metode Euler -->
            <div class="result-card">
                <span class="method-badge euler-badge">Metode Euler</span>
                <h3>Hasil Perhitungan</h3>
                <div style="max-height: 400px; overflow-y: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Iterasi</th>
                                <th>x</th>
                                <th>y</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($eulerResults as $index => $result)
                            <tr>
                                <td>{{ $index }}</td>
                                <td>{{ $result['x'] }}</td>
                                <td>{{ $result['y'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Hasil Metode Runge-Kutta -->
            <div class="result-card">
                <span class="method-badge rk-badge">Metode Runge-Kutta</span>
                <h3>Hasil Perhitungan</h3>
                <div style="max-height: 400px; overflow-y: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Iterasi</th>
                                <th>x</th>
                                <th>y</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rungeKuttaResults as $index => $result)
                            <tr>
                                <td>{{ $index }}</td>
                                <td>{{ $result['x'] }}</td>
                                <td>{{ $result['y'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Script untuk membuat grafik -->
        <script>
            // Ambil data dari PHP
            const eulerData = @json($eulerResults);
            const rungeKuttaData = @json($rungeKuttaResults);

            // Prepare data untuk Chart.js
            const labels = eulerData.map(item => item.x);
            const eulerValues = eulerData.map(item => item.y);
            const rungeKuttaValues = rungeKuttaData.map(item => item.y);

            // Buat grafik
            const ctx = document.getElementById('comparisonChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Metode Euler',
                            data: eulerValues,
                            borderColor: '#84fab0',
                            backgroundColor: 'rgba(132, 250, 176, 0.1)',
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.4
                        },
                        {
                            label: 'Metode Runge-Kutta',
                            data: rungeKuttaValues,
                            borderColor: '#fa709a',
                            backgroundColor: 'rgba(250, 112, 154, 0.1)',
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14,
                                    family: 'Poppins'
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            padding: 12,
                            titleFont: {
                                size: 14,
                                family: 'Poppins'
                            },
                            bodyFont: {
                                size: 13,
                                family: 'Poppins'
                            }
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Nilai x',
                                font: {
                                    size: 14,
                                    weight: 'bold',
                                    family: 'Poppins'
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Nilai y',
                                font: {
                                    size: 14,
                                    weight: 'bold',
                                    family: 'Poppins'
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        }
                    }
                }
            });
        </script>
        @endif
    </div>

    <!-- Script untuk scroll to top button -->
    <script>
        const scrollTopBtn = document.getElementById('scrollTop');
        
        // Tampilkan tombol saat scroll ke bawah
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTopBtn.classList.add('active');
            } else {
                scrollTopBtn.classList.remove('active');
            }
        });

        // Scroll ke atas saat tombol diklik
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>