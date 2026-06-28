<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Mood;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FinalController extends Controller
{
    public function index(Request $request, User $user)
    {
        // Ambil mood awal dari tabel moods untuk user
        $mood = Mood::where('user_id', $user->id)
                    ->orderBy('created_at', 'asc')
                    ->first();

        // Nilai default jika mood awal tidak ditemukan
        $initialMood = $mood ? $mood->mood_awal : 'Tidak tersedia';
        $initialStressCategory = $mood ? $mood->stress_category : 'Tidak diketahui';

        // Ambil posisi akhir dari sesi permainan (diasumsikan dari gameData)
        $finalPosition = session('final_position', 1); // Default ke 1 jika tidak ada
        $finalMood = $this->determineFinalMood($initialMood, $finalPosition);

        // Simpan atau perbarui mood akhir ke tabel moods
        if ($mood) {
            $mood->update(['mood_akhir' => $finalMood]);
        } else {
            Mood::create([
                'user_id' => $user->id,
                'mood_awal' => $initialMood,
                'stress_category' => $initialStressCategory,
                'mood_akhir' => $finalMood
            ]);
        }

        // Ambil rekomendasi nutrisi dari GPT API
        $nutritionRecommendations = $this->getNutritionRecommendations($initialStressCategory, $initialStressCategory); // Gunakan stress_category yang sama jika belum ada logika khusus

        return view('final', [
            'user' => $user,
            'initialMood' => $initialMood,
            'initialStressCategory' => $initialStressCategory,
            'finalMood' => $finalMood,
            'nutritionRecommendations' => $nutritionRecommendations
        ]);
    }

    public function store(Request $request, User $user)
    {
        // Metode ini tidak lagi membutuhkan input manual, jadi kita abaikan validasi
        // Ambil posisi akhir dari sesi atau parameter (misalnya dari board.blade.php)
        $finalPosition = $request->input('final_position', session('final_position', 1));

        // Ambil mood awal
        $mood = Mood::where('user_id', $user->id)
                    ->orderBy('created_at', 'asc')
                    ->first();

        $initialMood = $mood ? $mood->mood_awal : 'Tidak tersedia';
        $initialStressCategory = $mood ? $mood->stress_category : 'Tidak diketahui';
        $finalMood = $this->determineFinalMood($initialMood, $finalPosition);

        // Perbarui atau simpan mood akhir
        if ($mood) {
            $mood->update(['mood_akhir' => $finalMood]);
        } else {
            Mood::create([
                'user_id' => $user->id,
                'mood_awal' => $initialMood,
                'stress_category' => $initialStressCategory,
                'mood_akhir' => $finalMood
            ]);
        }

        // Ambil rekomendasi nutrisi
        $nutritionRecommendations = $this->getNutritionRecommendations($initialStressCategory, $initialStressCategory); // Akan disesuaikan jika ada logika stress_category baru

        return view('final', [
            'user' => $user,
            'initialMood' => $initialMood,
            'initialStressCategory' => $initialStressCategory,
            'finalMood' => $finalMood,
            'nutritionRecommendations' => $nutritionRecommendations
        ]);
    }

    private function determineFinalMood($initialMood, $finalPosition)
    {
        // Logika sederhana untuk menentukan mood akhir berdasarkan posisi akhir
        if ($finalPosition >= 35) {
            // Jika mencapai FINISH, asumsi mood meningkat
            return $initialMood === 'Sedih' ? 'Senang' : 'Sangat ' . $initialMood;
        } else {
            // Jika tidak mencapai FINISH, mood tetap sama atau sedikit membaik
            return $initialMood === 'Sedih' ? 'Netral' : $initialMood;
        }
    }

    private function getNutritionRecommendations($initialStressCategory, $finalStressCategory)
    {
        $apiKey = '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';
        $endpoint = 'https://api.openai.com/v1/chat/completions';

        $prompt = "Berikan daftar rekomendasi nutrisi untuk mengelola stres bagi seseorang dengan kategori stres awal: {$initialStressCategory}";
        if ($finalStressCategory && $finalStressCategory !== $initialStressCategory) {
            $prompt .= " dan kategori stres akhir: {$finalStressCategory} setelah bermain game terapeutik. Sarankan makanan dan nutrisi yang dapat membantu mengurangi stres, dengan mempertimbangkan perubahan kategori stres.";
        } else {
            $prompt .= ". Sarankan makanan dan nutrisi yang dapat membantu mengurangi stres.";
        }
        $prompt .= " Format respons sebagai daftar singkat dengan poin-poin, setiap poin dimulai dengan tanda '-'. Jangan sertakan teks pengantar atau penjelasan, hanya daftar.";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json'
            ])->post($endpoint, [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 200,
                'temperature' => 0.7
            ]);

            if ($response->successful()) {
                $content = $response->json()['choices'][0]['message']['content'];
                return array_filter(explode("\n", trim($content))); // Filter untuk menghindari elemen kosong
            }
        } catch (\Exception $e) {
            Log::error('Gagal mengambil rekomendasi nutrisi: ' . $e->getMessage());
        }

        // Rekomendasi cadangan jika API gagal
        return [
            '- Makanan kaya magnesium: bayam, kacang almond, alpukat',
            '- Makanan kaya vitamin C: jeruk, stroberi, paprika',
            '- Makanan kaya omega-3: salmon, kenari, biji chia',
            '- Teh herbal: chamomile, peppermint',
            '- Cokelat hitam (konsumsi dalam jumlah sedang)'
        ];
    }
}