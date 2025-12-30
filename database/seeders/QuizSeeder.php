<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Answer;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Quiz 1: Dasar Metode Numerik
        $quiz1 = Quiz::create([
            'title' => 'Quiz Dasar Metode Numerik',
            'description' => 'Uji pemahamanmu tentang dasar-dasar metode Euler dan Runge-Kutta untuk menyelesaikan persamaan diferensial.',
            'time_limit' => 600, // 10 minutes
            'passing_score' => 70,
            'is_active' => true,
        ]);

        // Question 1
        $q1 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Apa yang dimaksud dengan Metode Euler?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 1,
        ]);

        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Metode numerik untuk menyelesaikan persamaan diferensial biasa (ODE) dengan pendekatan linear', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Metode untuk mencari akar persamaan kuadrat', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Metode interpolasi polinomial', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q1->id, 'answer_text' => 'Metode integrasi numerik menggunakan trapesium', 'is_correct' => false, 'order' => 4]);

        // Question 2
        $q2 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Rumus dasar Metode Euler adalah...',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 2,
        ]);

        Answer::create(['question_id' => $q2->id, 'answer_text' => 'y(n+1) = y(n) + h * f(x(n), y(n))', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'y(n+1) = y(n) - h * f(x(n), y(n))', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'y(n+1) = y(n) * h * f(x(n), y(n))', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2->id, 'answer_text' => 'y(n+1) = y(n) / h * f(x(n), y(n))', 'is_correct' => false, 'order' => 4]);

        // Question 3
        $q3 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Apa keuntungan utama Metode Runge-Kutta dibanding Metode Euler?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 3,
        ]);

        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Memberikan hasil yang lebih akurat dengan error yang lebih kecil', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Lebih cepat dalam komputasi', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Lebih mudah dipahami', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q3->id, 'answer_text' => 'Membutuhkan memori yang lebih sedikit', 'is_correct' => false, 'order' => 4]);

        // Question 4
        $q4 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Dalam Metode Runge-Kutta orde 4, berapa kali evaluasi fungsi f(x,y) dilakukan per langkah?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 4,
        ]);

        Answer::create(['question_id' => $q4->id, 'answer_text' => '4 kali (k1, k2, k3, k4)', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => '2 kali', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => '1 kali', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q4->id, 'answer_text' => '8 kali', 'is_correct' => false, 'order' => 4]);

        // Question 5
        $q5 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Apa yang dimaksud dengan "step size" (h) dalam metode numerik?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 5,
        ]);

        Answer::create(['question_id' => $q5->id, 'answer_text' => 'Jarak atau interval antara titik-titik perhitungan', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q5->id, 'answer_text' => 'Jumlah iterasi yang dilakukan', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q5->id, 'answer_text' => 'Tingkat kesalahan maksimum yang diperbolehkan', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q5->id, 'answer_text' => 'Ukuran memori yang digunakan', 'is_correct' => false, 'order' => 4]);

        // Question 6
        $q6 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Pengaruh step size (h) yang lebih kecil terhadap akurasi adalah...',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 6,
        ]);

        Answer::create(['question_id' => $q6->id, 'answer_text' => 'Akurasi meningkat tetapi waktu komputasi bertambah', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q6->id, 'answer_text' => 'Akurasi menurun', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q6->id, 'answer_text' => 'Tidak ada pengaruh terhadap akurasi', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q6->id, 'answer_text' => 'Akurasi meningkat dan waktu komputasi berkurang', 'is_correct' => false, 'order' => 4]);

        // Question 7
        $q7 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Metode Euler termasuk dalam kategori metode orde berapa?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 7,
        ]);

        Answer::create(['question_id' => $q7->id, 'answer_text' => 'Orde 1 (first order)', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q7->id, 'answer_text' => 'Orde 2', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q7->id, 'answer_text' => 'Orde 3', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q7->id, 'answer_text' => 'Orde 4', 'is_correct' => false, 'order' => 4]);

        // Question 8
        $q8 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Apa singkatan dari ODE dalam konteks metode numerik?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 8,
        ]);

        Answer::create(['question_id' => $q8->id, 'answer_text' => 'Ordinary Differential Equation (Persamaan Diferensial Biasa)', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q8->id, 'answer_text' => 'Optimal Data Estimation', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q8->id, 'answer_text' => 'Operator Derivative Equation', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q8->id, 'answer_text' => 'Object-Driven Engineering', 'is_correct' => false, 'order' => 4]);

        // Question 9
        $q9 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Dalam perhitungan k2 pada Metode Runge-Kutta, nilai x dan y yang digunakan adalah...',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 9,
        ]);

        Answer::create(['question_id' => $q9->id, 'answer_text' => 'x + h/2 dan y + k1*h/2', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q9->id, 'answer_text' => 'x + h dan y + k1*h', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q9->id, 'answer_text' => 'x dan y (nilai awal)', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q9->id, 'answer_text' => 'x + h/4 dan y + k1*h/4', 'is_correct' => false, 'order' => 4]);

        // Question 10
        $q10 = Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'Mengapa Metode Runge-Kutta lebih banyak digunakan dalam aplikasi praktis dibanding Metode Euler?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 10,
        ]);

        Answer::create(['question_id' => $q10->id, 'answer_text' => 'Karena memberikan akurasi yang jauh lebih baik dengan error yang lebih kecil', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q10->id, 'answer_text' => 'Karena lebih mudah diprogram', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q10->id, 'answer_text' => 'Karena menggunakan memori yang lebih sedikit', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q10->id, 'answer_text' => 'Karena ditemukan lebih dahulu', 'is_correct' => false, 'order' => 4]);

        // Create Quiz 2: Advanced Quiz
        $quiz2 = Quiz::create([
            'title' => 'Quiz Advanced: Aplikasi Metode Numerik',
            'description' => 'Quiz tingkat lanjut untuk menguji pemahaman mendalam tentang penerapan metode Euler dan Runge-Kutta dalam berbagai kasus.',
            'time_limit' => 900, // 15 minutes
            'passing_score' => 75,
            'is_active' => true,
        ]);

        // Question 1 for Quiz 2
        $q2_1 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Jika dy/dx = x + y dengan y(0) = 1, h = 0.1, dan x = 0.1, berapakah nilai y(0.1) menggunakan Metode Euler?',
            'question_type' => 'multiple_choice',
            'points' => 15,
            'order' => 1,
        ]);

        Answer::create(['question_id' => $q2_1->id, 'answer_text' => '1.1', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_1->id, 'answer_text' => '1.0', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_1->id, 'answer_text' => '1.2', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_1->id, 'answer_text' => '0.9', 'is_correct' => false, 'order' => 4]);

        // Question 2 for Quiz 2
        $q2_2 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Dalam implementasi Runge-Kutta RK4, nilai y(n+1) dihitung dengan rumus...',
            'question_type' => 'multiple_choice',
            'points' => 15,
            'order' => 2,
        ]);

        Answer::create(['question_id' => $q2_2->id, 'answer_text' => 'y(n+1) = y(n) + (k1 + 2*k2 + 2*k3 + k4) * h/6', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_2->id, 'answer_text' => 'y(n+1) = y(n) + (k1 + k2 + k3 + k4) * h/4', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_2->id, 'answer_text' => 'y(n+1) = y(n) + k4 * h', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_2->id, 'answer_text' => 'y(n+1) = y(n) + (k1 + k4) * h/2', 'is_correct' => false, 'order' => 4]);

        // Question 3 for Quiz 2
        $q2_3 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Error lokal pada Metode Euler adalah proporsional terhadap...',
            'question_type' => 'multiple_choice',
            'points' => 15,
            'order' => 3,
        ]);

        Answer::create(['question_id' => $q2_3->id, 'answer_text' => 'h² (h kuadrat)', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_3->id, 'answer_text' => 'h (h linear)', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_3->id, 'answer_text' => 'h³ (h kubik)', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_3->id, 'answer_text' => 'h⁵ (h pangkat 5)', 'is_correct' => false, 'order' => 4]);

        // Question 4 for Quiz 2
        $q2_4 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Error lokal pada Metode Runge-Kutta RK4 adalah proporsional terhadap...',
            'question_type' => 'multiple_choice',
            'points' => 15,
            'order' => 4,
        ]);

        Answer::create(['question_id' => $q2_4->id, 'answer_text' => 'h⁵ (h pangkat 5)', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_4->id, 'answer_text' => 'h² (h kuadrat)', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_4->id, 'answer_text' => 'h³ (h kubik)', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_4->id, 'answer_text' => 'h⁴ (h pangkat 4)', 'is_correct' => false, 'order' => 4]);

        // Question 5 for Quiz 2
        $q2_5 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Kapan sebaiknya menggunakan Metode Euler dibanding Runge-Kutta?',
            'question_type' => 'multiple_choice',
            'points' => 10,
            'order' => 5,
        ]);

        Answer::create(['question_id' => $q2_5->id, 'answer_text' => 'Ketika butuh perhitungan cepat dan akurasi tinggi tidak terlalu kritis', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_5->id, 'answer_text' => 'Ketika butuh akurasi sangat tinggi', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_5->id, 'answer_text' => 'Untuk semua kasus tanpa exception', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_5->id, 'answer_text' => 'Tidak pernah, Runge-Kutta selalu lebih baik', 'is_correct' => false, 'order' => 4]);

        // Question 6 for Quiz 2
        $q2_6 = Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'Manakah pernyataan yang BENAR tentang stabilitas numerik?',
            'question_type' => 'multiple_choice',
            'points' => 15,
            'order' => 6,
        ]);

        Answer::create(['question_id' => $q2_6->id, 'answer_text' => 'Step size yang terlalu besar dapat menyebabkan solusi numerik menjadi tidak stabil', 'is_correct' => true, 'order' => 1]);
        Answer::create(['question_id' => $q2_6->id, 'answer_text' => 'Step size tidak mempengaruhi stabilitas', 'is_correct' => false, 'order' => 2]);
        Answer::create(['question_id' => $q2_6->id, 'answer_text' => 'Semakin besar step size, semakin stabil solusinya', 'is_correct' => false, 'order' => 3]);
        Answer::create(['question_id' => $q2_6->id, 'answer_text' => 'Metode Euler selalu lebih stabil daripada Runge-Kutta', 'is_correct' => false, 'order' => 4]);
    }
}
