<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Card;
use App\Models\Mood;

class GameController extends Controller
{
    public function index(User $user)
    {
        return view('game.board', [
            'user' => $user
        ]);
    }

    public function drawCard(Request $request, User $user)
    {
        // Ambil stress_category dari tabel moods
        $mood = Mood::where('user_id', $user->id)->first();

        if (!$mood || !isset($mood->stress_category)) {
            return response()->json([
                'error' => 'Kategori stres tidak ditemukan untuk pengguna ini.'
            ], 404);
        }

        $stressCategory = $mood->stress_category;

        // Validasi stress_category
        if (!in_array($stressCategory, [1, 2, 3, 4])) {
            return response()->json([
                'error' => 'Kategori stres tidak valid.'
            ], 400);
        }

        // Ambil daftar kartu yang sudah ditarik dari request
        $drawnCards = $request->input('drawn_cards', []);

        // Ambil kartu yang belum ditarik untuk kategori ini
        $card = Card::where('category', $stressCategory)
            ->whereNotIn('instruction', $drawnCards)
            ->inRandomOrder()
            ->first();

        if (!$card) {
            return response()->json([
                'error' => 'Tidak ada kartu baru yang tersedia untuk kategori stres ' . $stressCategory,
                'reset_category' => true // Sinyal untuk reset drawnCards di frontend
            ], 404);
        }

        // Map kategori ke warna
        $colorMap = [
            1 => 'Merah',
            2 => 'Kuning',
            3 => 'Biru',
            4 => 'Hijau'
        ];

        return response()->json([
            'title' => $card->instruction,
            'description' => $card->instruction,
            'color' => $colorMap[$stressCategory] ?? 'Merah',
            'category' => $stressCategory
        ]);
    }
}