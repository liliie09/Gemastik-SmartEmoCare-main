    let model;
    let predictionInterval = null;
    let lastPredictionResult= null;
    const webcamElement = document.getElementById("webcam");
    const startBtn = document.getElementById("startBtn");
    const stopBtn = document.getElementById("stopBtn");

    const labels = [
        ["anger", 1],
        ["disgust", 1],
        ["fear", 1],
        ["sad", 2],
        ["contempt", 2],
        ["neutral", 3],
        ["surprise", 3],
        ["happy", 4]
    ];

    // Ganti IP ESP32 sesuai yang muncul di Serial Monitor
    const ESP32_IP = "http://10.243.175.83"; 

    async function setupWebcam() {
        try {
            // console.log("[DEBUG] Mengakses webcam...");
            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
            webcamElement.srcObject = stream;

            return new Promise((resolve) => {
                webcamElement.onloadeddata = () => {
                    // console.log("[DEBUG] Webcam berhasil diinisialisasi.");
                    resolve();
                };
            });
        } catch (err) {
            // console.error(`[ERROR] Gagal mengakses webcam: ${err.name} - ${err.message}`);
            throw err;
        }
    }

    async function loadModel() {
        const baseURL = window.location.origin;
        // console.log(`[DEBUG] Memuat model dari: ${baseURL}/tf_model/model.json`);
        model = await tf.loadGraphModel(`${baseURL}/tf_model/model.json`);
        // console.log("[DEBUG] Model berhasil dimuat.");
    }

    function preprocessFrame(video) {
        // console.log("[DEBUG] Memproses frame dari webcam...");
        return tf.tidy(() => {
            let img = tf.browser.fromPixels(video);
            img = tf.image.resizeBilinear(img, [96, 96]);
            img = img.toFloat().div(255);
            img = img.transpose([2, 0, 1]);
            return img.expandDims(0);
        });
    }

    function softmax(logits) {
        const maxLogit = Math.max(...logits); // stabilisasi numerik
        const exps = logits.map(l => Math.exp(l - maxLogit));
        const sumExps = exps.reduce((a, b) => a + b, 0);
        return exps.map(e => e / sumExps);
    }

    async function sendInitialZero() {
        // console.log("[DEBUG] Kirim nilai awal 0 ke ESP32");
        try {
            const res = await fetch(`${ESP32_IP}/lamp?nomor=0`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            // console.log(`[DEBUG] Respon dari ESP32 untuk nilai 0: ${await res.text()}`);
        } catch (err) {
            // console.error("[ERROR] Gagal kirim nilai 0 ke ESP32:", err);
        }
    }


    async function predict() {
        // console.log("[DEBUG] predict() called");
        if (!webcamElement) return;
        if (!model) {
            // console.error("[ERROR] Model belum dimuat");
            return;
        }

        const inputTensor = preprocessFrame(webcamElement);
        const prediction = model.execute({ input: inputTensor }, "Identity:0");
        const logits = await prediction.data();

        const probs = softmax(Array.from(logits));
        const topClass = probs.indexOf(Math.max(...probs));
        const percentage = probs[topClass] * 100;

        let category;
        if (percentage >= 75) category = 1;
        else if (percentage >= 50) category = 2;
        else if (percentage >= 25) category = 3;
        else category = 4;

        const emosi = labels[topClass][0];
        const lampu = labels[topClass][1];

        // console.log(`[DEBUG] Emosi="${emosi}", Lampu=${lampu}, Persentase=${percentage.toFixed(2)}%, Kategori=${category}`);

        lastPredictionResult = { emosi, lampu, percentage: percentage.toFixed(2), category };

        const stressCategoryEl = document.getElementById("stressCategory");
        const percentageEl = document.getElementById("percentage");
        if (stressCategoryEl) stressCategoryEl.textContent = category;
        if (percentageEl) percentageEl.textContent = percentage.toFixed(2) + "%";

        // Kirim ke ESP32
        try {
            const res = await fetch(`${ESP32_IP}/lamp?nomor=${lampu}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            // console.log(`[DEBUG] Perintah Lampu=${lampu} terkirim ke ESP32`);
        } catch (err) {
            // console.error("[ERROR] Gagal kirim ke ESP32:", err);
        }

        tf.dispose([inputTensor, prediction]);
    }





    async function init() {
    await loadModel();
    await setupWebcam();

    // Kirim nilai 0 sekali saat load halaman sebelum prediksi berjalan
    await sendInitialZero();

    const currentPath = window.location.pathname;
    const questionPageRegex = /^\/questions\/\d+$/;  // Sesuaikan regex dengan rute questions/:id

    // Tombol start hanya ada di halaman /questions/:id
    if (startBtn) {
        startBtn.addEventListener('click', async (e) => {
            e.preventDefault(); // prevent default link behavior kalau ada
            // Redirect ke /boardgame tanpa set localStorage
            window.location.href = "/boardgame";
            // console.log("[DEBUG] Redirect ke /boardgame, prediksi akan otomatis start di halaman itu.");
        });
    }

    // Kalau halaman bukan /questions/:id maka langsung mulai prediksi otomatis
    if (!questionPageRegex.test(currentPath)) {
        // console.log("[DEBUG] Halaman bukan /questions/:id, mulai prediksi otomatis");
        predictionInterval = setInterval(predict, 1000);
    } else {
        // console.log("[DEBUG] Halaman /questions/:id, prediksi tidak dijalankan otomatis");
    }

    if (stopBtn) {
        stopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clearInterval(predictionInterval);
            // console.log("[DEBUG] Prediksi dihentikan");

            if (!lastPredictionResult) {
                alert("Prediksi belum dilakukan, tidak ada data untuk disimpan.");
                return;
            }

            // Misal dapat userId dari URL (atau kamu simpan di variabel)
            // Ambil userId dari URL
            const pathParts = window.location.pathname.split("/"); // ["", "boardgame", "33"]
            let userId = null;
            if (pathParts.length >= 3 && pathParts[1] === "boardgame") {
                userId = parseInt(pathParts[2], 10);
            }

            // console.log("User ID:", userId);


            // Redirect ke halaman final dengan query params hasil prediksi
            const url = `/final/${userId}?category=${lastPredictionResult.category}&percentage=${lastPredictionResult.percentage}&mood=${encodeURIComponent(lastPredictionResult.emosi)}`;
            window.location.href = url;
        });
    }
}

init()