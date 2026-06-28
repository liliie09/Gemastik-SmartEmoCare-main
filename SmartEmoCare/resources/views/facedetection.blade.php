<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Face Detection</title>
  @vite(['resources/css/app.css'])
  <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.16.0/dist/tf.min.js"></script>

</head>
<body class="bg-[#FFFFF0] min-h-screen overflow-hidden relative">

  <!-- Background Image -->
  <img src="/img/bg3.png" alt="gambar1" class="w-full h-full object-cover absolute top-0 left-0 z-0" />

  <!-- Centered Detection Box -->
  <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-[#DBE4C94D] border border-[] rounded-2xl w-[450px] h-[200px] shadow-md flex flex-col justify-center items-center text-center px-6 z-10">
    <p class="text-lg text-gray-800 mb-6">
      <span class="font-medium">Face Detection is on</span> (Deteksi Wajah aktif), <br />
      tekan <span class="font-medium">Selanjutnya</span> untuk melanjutkan ke permainan.
    </p>
    <a href="/pra_cerita" class="bg-gradient-to-r from-sky-400 to-green-400 text-white px-6 py-2 rounded-md hover:opacity-90 transition">
      Selanjutnya
    </a>
  </div>
    <!-- Load Script Model -->
    <script src="{{ asset('tf_model/model_script.js') }}"></script>
</body>
</html>
