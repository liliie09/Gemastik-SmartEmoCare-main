<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mood;
use App\Models\QuestionnaireAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionnaireController extends Controller
{
    public function show(User $user)
    {
        $questions = [
            "Apakah kamu sering merasa gugup, cemas, atau gelisah?",
            "Apakah kamu merasa sulit berhenti khawatir tentang banyak hal?",
            "Apakah kamu merasa khawatir berlebihan, bahkan untuk hal kecil?",
            "Apakah kamu sulit merasa tenang atau rileks?",
            "Apakah kamu merasa gelisah sampai sulit duduk diam?",
            "Apakah kamu jadi lebih mudah kesal atau tersinggung dari biasanya?",
            "Apakah kamu sering merasa takut tanpa alasan yang jelas?",
            "Apakah kamu merasa tidak tertarik lagi pada hal-hal yang biasanya kamu sukai?",
            "Apakah kamu merasa dirimu tidak berharga atau tidak penting?",
            "Apakah kamu merasa tidak ada hal yang bisa kamu tunggu atau harapkan ke depannya?"
        ];

        $showResult = false;
        return view('questions', compact('user', 'questions', 'showResult'));
    }

    public function store(User $user, Request $request)
{
    $request->validate([
        'answers' => 'required|array|size:10',
        'answers.*' => 'required|integer|min:0|max:3',
        'questions' => 'sometimes|array',
    ]);

    $answers = $request->input('answers');
    $reverseItems = [3, 4, 6, 7]; // indeks pertanyaan yang perlu reverse scoring (jika ada)
    $score = 0;

    DB::beginTransaction();
    try {
        foreach ($answers as $index => $ans) {
            $value = (int)$ans;

            // Jika perlu reverse scoring untuk pertanyaan tertentu
            if (in_array($index, $reverseItems, true)) {
                $value = 3 - $value;
            }

            $score += $value;

            QuestionnaireAnswer::create([
                'user_id' => $user->id,
                'question' => $request->input("questions.$index", "Question " . ($index + 1)),
                'answer' => $ans,
            ]);
        }

        $maxScore = count($answers) * 3; // max skor = jumlah pertanyaan x 3 (skala max)

        $percentage = round(($score / $maxScore) * 100, 1);

        // Mapping persentase ke warna dan kategori stres
        if ($percentage <= 25) {
            $colorLabel = 'Hijau';
            $stressClass = 'Sehat / Sangat Baik';
            $category = 4;
        } elseif ($percentage <= 50) {
            $colorLabel = 'Biru';
            $stressClass = 'Stres Rendah';
            $category = 3;
        } elseif ($percentage <= 75) {
            $colorLabel = 'Kuning';
            $stressClass = 'Stres Sedang';
            $category = 2;
        } else {
            $colorLabel = 'Merah';
            $stressClass = 'Stres Tinggi';
            $category = 1;
        }

        // Simpan hasil mood awal & kategori
        Mood::updateOrCreate(
            ['user_id' => $user->id],
            ['mood_awal' => $percentage, 'stress_category' => $category]
        );

        DB::commit();

        // Tampilkan kembali view dengan modal hasil
        $questions = [
            "Apakah kamu sering merasa gugup, cemas, atau gelisah?",
            "Apakah kamu merasa sulit berhenti khawatir tentang banyak hal?",
            "Apakah kamu merasa khawatir berlebihan, bahkan untuk hal kecil?",
            "Apakah kamu sulit merasa tenang atau rileks?",
            "Apakah kamu merasa gelisah sampai sulit duduk diam?",
            "Apakah kamu jadi lebih mudah kesal atau tersinggung dari biasanya?",
            "Apakah kamu sering merasa takut tanpa alasan yang jelas?",
            "Apakah kamu merasa tidak tertarik lagi pada hal-hal yang biasanya kamu sukai?",
            "Apakah kamu merasa dirimu tidak berharga atau tidak penting?",
            "Apakah kamu merasa tidak ada hal yang bisa kamu tunggu atau harapkan ke depannya?"
        ];

        return view('questions', [
            'user' => $user,
            'questions' => $questions,
            'showResult' => true,
            'score' => $score,
            'category_label' => $colorLabel . ' (' . $stressClass . ')',
            'percentage' => $percentage,
            'category' => $category,
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }
}



    private function normCdfApprox($z)
    {
        $absZ = abs($z);
        $t = 1.0 / (1.0 + 0.2316419 * $absZ);
        $d = 0.3989422804014327 * exp(-0.5 * $absZ * $absZ);
        $p = $d * $t * (0.319381530 + $t * (-0.356563782 + $t * (1.781477937 + $t * (-1.821255978 + $t * 1.330274429))));
        return ($z >= 0) ? (1.0 - $p) : $p;
    }
}