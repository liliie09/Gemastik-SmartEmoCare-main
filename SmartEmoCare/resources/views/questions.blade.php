<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @vite(['resources/css/app.css'])
  <title>Skala Pertanyaan</title>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.16.0/dist/tf.min.js"></script>
</head>
<body>
    
  <section class="bg-[#FFFFF0] min-h-screen py-10 px-4 md:px-10">
    <!-- Back Button -->
    <div class="flex items-center mb-6">
      <a href="/" class="flex items-center text-gray-800 hover:underline">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Home page
      </a>
    </div>

    <!-- Heading -->
    <h2 class="text-center text-gray-800 text-lg md:text-xl font-medium mb-8">
        Silakan jawab beberapa pertanyaan berikut sebelum lanjut ke tahap berikutnya
    </h2>


    <!-- Box Pertanyaan -->
    <div class="bg-[#f9f9e8] rounded-xl border border-gray-300 shadow-sm px-4 md:px-8 py-6 max-w-3xl mx-auto space-y-8">

        <form id="questionForm" action="{{ route('questions.store', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @foreach ($questions as $index => $question)
                <div class="text-center space-y-3 border-b pb-4">
                    <!-- Pertanyaan -->
                    <p class="text-gray-800 font-medium">{{ $question }}</p>
                    <input type="hidden" name="questions[{{ $index }}]" value="{{ $question }}">

                    <!-- Skala Jawaban -->
                    <div class="flex justify-center gap-8">
                        @php
                            $options = [
                                0 => 'Tidak Pernah',
                                1 => 'Kadang-kadang',
                                2 => 'Sering',
                                3 => 'Hampir setiap hari',
                            ];
                        @endphp
                        @foreach ($options as $value => $label)
                            <label class="flex flex-col items-center">
                                <input type="radio" name="answers[{{ $index }}]" value="{{ $value }}" required
                                       class="appearance-none w-6 h-6 rounded-full border border-gray-400 checked:bg-sky-400 mb-1">
                                <span class="text-sm text-gray-700">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Tombol Submit -->
            <div class="flex justify-end pt-8">
                <button type="submit"
                        class="bg-gradient-to-r from-sky-400 to-green-400 text-white font-medium px-6 py-2 rounded-md hover:opacity-90 transition">
                    Selanjutnya
                </button>
            </div>
        </form>
    </div>
</section>

{{-- Modal hasil --}}
@if(isset($showResult) && $showResult)
    <div id="resultModal" class="fixed inset-0 flex items-center justify-center backdrop-blur-xs bg-opacity-50 z-50 ">
      <video id="webcam" autoplay playsinline muted width="96" height="96" style="display:None;"></video>
        <!-- Load Script Model -->
        <script src="{{ asset('tf_model/model_script.js') }}"></script>
        <div class="p-6 rounded-xl shadow-lg text-center max-w-md bg-gradient-to-r from-[#00B800] to-[#0099FF] bg-opacity-40 bg-cover bg-center">
          
          <h2 class="text-xl font-bold mb-4">Hasil Tingkat Stres</h2>

          <p class="mb-2">Kategori: <strong>{{ $category_label ?? 'N/A' }}</strong></p>
          <p class="mb-2">Skor total: <strong>{{ $score ?? 'N/A' }}</strong></p>
          <p class="mb-4">Persentase: <strong>{{ $percentage ?? 'N/A' }}%</strong></p>

          <div class="flex justify-center gap-3">
              <a id="startBtn"
                href="{{ route('board.index', $user->id) }}"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                  Lanjut ke Boardgame
              </a>


              <a href="{{ route('questions.show', $user->id) }}"
                  class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded">
                  Tutup
              </a>
          </div>
        </div>
        
    </div>
@endif
</body>
        
</html>
