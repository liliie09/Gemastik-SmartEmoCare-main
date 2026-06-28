<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Perjalanan - Perjalanan Hidup</title>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.16.0/dist/tf.min.js"></script>

    @vite(['resources/css/app.css'])
    <style>
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 1; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.5; }
        }

        .card {
            background: linear-gradient(135deg, #2d3748, #4a5568);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .form-input {
            background: rgba(126, 186, 111, 0.737);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
        }

        .form-input:focus {
            outline: none;
            border-color: #48bb78;
        }

        .submit-button {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .submit-button:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-[#f6fff0] min-h-screen">
    <!-- Particle Background -->
    <div class="particles">
        <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; animation-delay: 1s;"></div>
        <div class="particle" style="left: 30%; animation-delay: 2s;"></div>
        <div class="particle" style="left: 40%; animation-delay: 3s;"></div>
        <div class="particle" style="left: 50%; animation-delay: 4s;"></div>
        <div class="particle" style="left: 60%; animation-delay: 5s;"></div>
        <div class="particle" style="left: 70%; animation-delay: 0.5s;"></div>
        <div class="particle" style="left: 80%; animation-delay: 1.5s;"></div>
        <div class="particle" style="left: 90%; animation-delay: 2.5s;"></div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-700 mb-4 bg-gradient-to-r from-yellow-400 to-orange-500 bg-clip-text ">
                🎉 Ringkasan Perjalanan
            </h1>
            <p class="text-xl text-blue-400">Refleksi mood dan rekomendasi nutrisi untuk Anda</p>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="card mb-6">
                <h2 class="text-2xl font-bold text-white mb-4">Mood Awal</h2>
                <p class="text-lg text-blue-400">Mood: <span class="font-semibold">{{ $initialMood }}</span></p>
                <p class="text-lg text-blue-400">Kategori Stres: <span class="font-semibold">{{ $initialStressCategory }}</span></p>
            </div>

            <div  class="card mb-6">
                <h2 class="text-2xl font-bold text-white mb-4">Mood Akhir</h2>
                <p class="text-lg text-blue-400">Mood: <span id="percentage">-</span></p>
                <p class="text-lg text-blue-400">Kategori Stres: <span id="stressCategory">-</span></p>
            </div>


            <div class="card">
                <h2 class="text-2xl font-bold text-white mb-4">Rekomendasi Nutrisi</h2>
                <ul class="text-blue-400 space-y-2">
                    @foreach($nutritionRecommendations as $recommendation)
                        <li>{{ $recommendation }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="/" class="text-blue-400 hover:text-blue-100 underline">Kembali ke Beranda</a>
        </div>
    </div>
</body>
    
    <script>
    document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const category = params.get('category');
    const percentage = params.get('percentage');
    const mood = params.get('mood');

    if (category && percentage && mood) {
        document.getElementById('stressCategory').textContent = category;
        document.getElementById('percentage').textContent = percentage + '%';
        document.getElementById('mood').textContent = mood;
    } else {
        console.warn('Data prediksi tidak ditemukan di URL');
    }
    });
    </script>
</html>