<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NumericalMethodController extends Controller
{
    /**
     * Menampilkan halaman utama kalkulator
     */
    public function index()
    {
        return view('calculator');
    }

    /**
     * Memproses perhitungan metode Euler dan Runge-Kutta
     */
    public function calculate(Request $request)
    {
        // Validasi input dari user
        $request->validate([
            'function' => 'required|string',  // Fungsi diferensial yang diinput user
            'x0' => 'required|numeric',       // Nilai awal x
            'y0' => 'required|numeric',       // Nilai awal y
            'h' => 'required|numeric|min:0.001', // Step size (ukuran langkah)
            'xn' => 'required|numeric'        // Nilai akhir x
        ]);

        // Ambil data dari form
        $function = $request->function;
        $x0 = floatval($request->x0);
        $y0 = floatval($request->y0);
        $h = floatval($request->h);
        $xn = floatval($request->xn);

        // Hitung menggunakan kedua metode
        $eulerResults = $this->eulerMethod($function, $x0, $y0, $h, $xn);
        $rungeKuttaResults = $this->rungeKuttaMethod($function, $x0, $y0, $h, $xn);

        // Kirim hasil ke view
        return view('calculator', [
            'eulerResults' => $eulerResults,
            'rungeKuttaResults' => $rungeKuttaResults,
            'inputs' => [
                'function' => $function,
                'x0' => $x0,
                'y0' => $y0,
                'h' => $h,
                'xn' => $xn
            ]
        ]);
    }

    /**
     * Metode Euler untuk menyelesaikan ODE
     * Formula: y(n+1) = y(n) + h * f(x(n), y(n))
     */
    private function eulerMethod($function, $x0, $y0, $h, $xn)
    {
        $results = [];
        $x = $x0;
        $y = $y0;

        // Iterasi dari x0 sampai xn
        while ($x <= $xn) {
            // Simpan hasil setiap step
            $results[] = [
                'x' => round($x, 6),
                'y' => round($y, 6)
            ];

            // Hitung nilai fungsi f(x, y)
            $fx = $this->evaluateFunction($function, $x, $y);

            // Update y menggunakan rumus Euler
            $y = $y + $h * $fx;

            // Update x untuk langkah berikutnya
            $x = $x + $h;
        }

        return $results;
    }

    /**
     * Metode Runge-Kutta Orde 4 untuk menyelesaikan ODE
     * Lebih akurat dari Euler karena menggunakan 4 slope berbeda
     */
    private function rungeKuttaMethod($function, $x0, $y0, $h, $xn)
    {
        $results = [];
        $x = $x0;
        $y = $y0;

        // Iterasi dari x0 sampai xn
        while ($x <= $xn) {
            // Simpan hasil setiap step
            $results[] = [
                'x' => round($x, 6),
                'y' => round($y, 6)
            ];

            // Hitung k1, k2, k3, k4 (4 slope berbeda)
            $k1 = $this->evaluateFunction($function, $x, $y);
            $k2 = $this->evaluateFunction($function, $x + $h/2, $y + $h * $k1/2);
            $k3 = $this->evaluateFunction($function, $x + $h/2, $y + $h * $k2/2);
            $k4 = $this->evaluateFunction($function, $x + $h, $y + $h * $k3);

            // Update y menggunakan weighted average dari k1, k2, k3, k4
            $y = $y + ($h / 6) * ($k1 + 2*$k2 + 2*$k3 + $k4);

            // Update x untuk langkah berikutnya
            $x = $x + $h;
        }

        return $results;
    }

    /**
     * Evaluasi fungsi f(x, y) yang diinput user
     * Mengubah string menjadi nilai numerik
     */
    private function evaluateFunction($function, $x, $y)
    {
        // Ganti 'x' dan 'y' dengan nilai aktual
        $expression = str_replace('x', $x, $function);
        $expression = str_replace('y', $y, $expression);

        // Ganti fungsi matematika
        $expression = str_replace('sin', 'sin', $expression);
        $expression = str_replace('cos', 'cos', $expression);
        $expression = str_replace('tan', 'tan', $expression);
        $expression = str_replace('exp', 'exp', $expression);
        $expression = str_replace('sqrt', 'sqrt', $expression);

        // Evaluasi ekspresi matematika
        try {
            // Gunakan eval dengan aman (hanya untuk demo, di production gunakan library parser)
            $result = eval("return $expression;");
            return $result;
        } catch (\Exception $e) {
            return 0;
        }
    }
}