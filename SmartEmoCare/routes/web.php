<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FinalController;
use App\Http\Controllers\FaceDetectionController;

Route::get('/', [UserController::class, 'form'])->name('user.form');
Route::post('/start', [UserController::class, 'store'])->name('user.store');

Route::get('/questions/{user}', [QuestionnaireController::class, 'show'])->name('questions.show');
Route::post('/questions/{user}', [QuestionnaireController::class, 'store'])->name('questions.store');
Route::get('/questions/{user}/result', [QuestionnaireController::class, 'showResult'])->name('questions.result');

Route::get('/boardgame/{user}', [GameController::class, 'index'])->name('board.index');
Route::get('/boardgame/{user}/draw-card', [GameController::class, 'drawCard'])->name('board.drawCard');

Route::get('/curhat/{user}', [ChatController::class, 'index'])->name('chat.index');
Route::post('/curhat/{user}', [ChatController::class, 'send'])->name('chat.send');

Route::get('/final/{user}', [FinalController::class, 'index'])->name('final.index');
Route::post('/final/{user}', [FinalController::class, 'store'])->name('final.store');
Route::get('/curhat/{user}', [ChatController::class, 'index'])->name('chat.index');
Route::post('/curhat/{user}', [ChatController::class, 'send'])->name('chat.send');

// Face Detection Route
Route::get('/start', function () {
    session(['prediksi' => true]);
    return 'Prediksi dimulai';
});

Route::get('/stop', function () {
    session(['prediksi' => false]);
    return 'Prediksi dihentikan';
});

Route::get('/status', function () {
    return response()->json(['prediksi' => session('prediksi', false)]);
});



Route::get('/facedetection', [FaceDetectionController::class, 'index'])->name('facedetection');

// Route::get('/pra_cerita', function () {
//     return view('pra_cerita ');
// });
Route::get('/pra_cerita/{user}', function (App\Models\User $user) {
    return view('pra_cerita', compact('user'));
})->name('pra_cerita');

