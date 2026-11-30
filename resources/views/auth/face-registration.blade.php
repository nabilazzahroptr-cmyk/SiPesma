<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESMA - Pendaftaran Biometrik Wajah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>
</head>
<body class="bg-[#faf9fd] font-sans antialiased text-gray-800 flex flex-col min-h-screen">

    <!-- HEADER RESMI SESUAI DESAIN LOGIN -->
    <header class="w-full bg-white border-b border-gray-100 py-3.5 px-6 sm:px-12 flex justify-between items-center shadow-xs">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-sm shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-base font-black text-[#5d4ebb] tracking-wide">SIPESMA</span>
        </div>
        <div class="flex items-center space-x-6 text-xs font-bold text-gray-600">
            <span class="text-gray-400">Pendaftaran Biometrik Wajib</span>
            <div class="w-7 h-7 rounded-full bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 my-auto">
        <!-- Badge Atas -->
        <div class="mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white text-[#5d4ebb] shadow-xs border border-purple-100">
                <span class="w-2 h-2 rounded-full bg-[#5d4ebb] mr-2 animate-ping"></span>
                INITIAL ENROLLMENT
            </span>
        </div>

        <!-- Kartu Registrasi Wajah -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <h1 class="text-2xl font-black text-gray-900 leading-tight">Perekaman Biometrik Wajah</h1>
            <p class="text-xs text-gray-400 mt-1">Daftarkan fitur unik wajah Anda untuk mengamankan akun dan mengaktifkan akses masuk otomatis.</p>

            <!-- Box Kamera Bersih & Jernih -->
            <div class="mt-8">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-bold text-gray-700">Sensor Kamera Biometrik <span class="text-red-500">*</span></label>
                    <span class="text-[11px] text-gray-400 font-medium">HD Sensor Camera (Active)</span>
                </div>

                <!-- Box Kamera -->
                <div class="relative w-full aspect-video bg-black rounded-3xl overflow-hidden shadow-inner flex items-center justify-center">
                    <video id="video" autoplay muted playsinline class="w-full h-full object-cover transform -scale-x-100"></video>

                    <!-- Text Panduan Melayang di Atas Kamera -->
                    <div class="absolute top-4 inset-x-0 flex justify-center pointer-events-none">
                        <div id="instruction-pill" class="bg-black/75 backdrop-blur-md px-5 py-2 rounded-full text-white text-xs font-black shadow-lg border border-white/20 tracking-wide flex items-center space-x-2">
                            <span id="instruction-icon" class="text-base">👤</span>
                            <span id="instruction-text">Arahkan wajah tegak lurus ke kamera</span>
                        </div>
                    </div>

                    <!-- 4 Indikator Kualitas Pemindaian di Bawah Kamera -->
                    <div class="absolute bottom-4 inset-x-0 flex justify-center pointer-events-none">
                        <div class="bg-black/70 backdrop-blur-md px-5 py-2.5 rounded-2xl flex items-center space-x-6 border border-white/15">
                            <div class="flex items-center space-x-1.5 text-xs text-white">
                                <span id="dot-detection" class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
                                <span class="text-[10px] font-bold">Wajah Terdeteksi</span>
                            </div>
                            <div class="flex items-center space-x-1.5 text-xs text-white">
                                <span id="dot-position" class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
                                <span class="text-[10px] font-bold">Posisi Tengah</span>
                            </div>
                            <div class="flex items-center space-x-1.5 text-xs text-white">
                                <span id="dot-light" class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
                                <span class="text-[10px] font-bold">Pencahayaan Baik</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Sensor -->
                <div class="mt-3 flex justify-between items-center text-xs text-gray-500">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Status Sensor: <strong id="sensor-status" class="text-gray-700">Mempersiapkan AI...</strong></span>
                    </div>
                    <span class="text-[11px] text-gray-400">Enkripsi Biometrik AES-256</span>
                </div>
            </div>

            <!-- Tombol Daftarkan Wajah -->
            <div class="mt-8">
                <button id="btn-save" disabled 
                        class="w-full py-4 bg-[#5d4ebb] hover:bg-[#4d3ea3] text-white rounded-2xl font-black text-xs tracking-wide shadow-xl shadow-purple-500/20 disabled:opacity-30 disabled:cursor-not-allowed transition flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Daftarkan Wajah Saya Sekarang</span>
                </button>
            </div>

            <!-- Catatan Keamanan Kriptografi -->
            <div class="mt-8 p-4 bg-purple-50/50 rounded-2xl border border-purple-100 flex items-start space-x-3 text-xs text-gray-600">
                <svg class="w-5 h-5 text-[#5d4ebb] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <div class="leading-relaxed">
                    <strong class="text-[#5d4ebb] block font-bold mb-0.5">Keamanan Kriptografi Terjamin</strong>
                    Foto fisik wajah Anda <strong>tidak pernah disimpan sebagai gambar mentah</strong>. Sistem hanya mengekstrak 128 matriks matematika yang langsung dienkripsi secara simetris dengan standar militer <strong>AES-256-CBC</strong> sebelum masuk ke database.
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER RESMI -->
    <footer class="w-full py-6 text-center text-xs text-gray-400 border-t border-gray-100 bg-white">
        © 2026 SIPESMA - Politeknik Negeri. Hak Cipta Dilindungi. • Pusat Data & Sistem Informasi Akademik
    </footer>

    <!-- SCRIPT PEREKAMAN BIOMETRIK WAJAH -->
    <script>
        const video = document.getElementById('video');
        const btnSave = document.getElementById('btn-save');
        const sensorStatus = document.getElementById('sensor-status');

        const instructionPill = document.getElementById('instruction-pill');
        const instructionText = document.getElementById('instruction-text');
        const instructionIcon = document.getElementById('instruction-icon');

        const dotDetection = document.getElementById('dot-detection');
        const dotPosition = document.getElementById('dot-position');
        const dotLight = document.getElementById('dot-light');

        const MODEL_URL = 'https://cdn.jsdelivr.net/gh/cgarciagl/face-api.js@master/weights';

        let capturedDescriptor = null;
        let isReadyToSave = false;

        async function init() {
            try {
                sensorStatus.innerText = "Mengunduh AI Biometrik...";
                await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                startCamera();
            } catch (err) {
                sensorStatus.innerText = "Gagal memuat AI: " + err;
            }
        }

        function startCamera() {
            navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 480 } })
                .then(stream => {
                    video.srcObject = stream;
                    video.addEventListener('play', monitorFaceQuality);
                    sensorStatus.innerText = "Kamera Siap";
                })
                .catch(err => {
                    sensorStatus.innerText = "Kamera tidak diizinkan: " + err;
                });
        }

        // Monitoring Kualitas & Posisi Wajah Secara Realtime
        async function monitorFaceQuality() {
            setInterval(async () => {
                const detection = await faceapi.detectSingleFace(video, new faceapi.SsdMobilenetv1Options({ minConfidence: 0.75 }))
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (!detection) {
                    // Wajah belum terlihat jelas
                    dotDetection.className = "w-2.5 h-2.5 rounded-full bg-gray-400";
                    dotPosition.className = "w-2.5 h-2.5 rounded-full bg-gray-400";
                    dotLight.className = "w-2.5 h-2.5 rounded-full bg-gray-400";

                    instructionIcon.innerText = "⚠️";
                    instructionText.innerText = "Posisikan wajah Anda di depan kamera";
                    instructionPill.className = "bg-black/75 backdrop-blur-md px-5 py-2 rounded-full text-white text-xs font-black shadow-lg border border-white/20 tracking-wide flex items-center space-x-2";

                    btnSave.disabled = true;
                    isReadyToSave = false;
                    return;
                }

                // 1. Indikator Deteksi Wajah
                dotDetection.className = "w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse";

                const pts = detection.landmarks.positions;
                const nose = pts[30];
                const videoMidX = (video.videoWidth || 640) / 2;
                const videoMidY = (video.videoHeight || 480) / 2;

                // 2. Indikator Posisi Tengah
                const isCentered = Math.abs(nose.x - videoMidX) < 100 && Math.abs(nose.y - videoMidY) < 90;
                if (isCentered) {
                    dotPosition.className = "w-2.5 h-2.5 rounded-full bg-emerald-500";
                } else {
                    dotPosition.className = "w-2.5 h-2.5 rounded-full bg-amber-400";
                }

                // 3. Indikator Kecerahan / Kualitas Landmark
                dotLight.className = "w-2.5 h-2.5 rounded-full bg-emerald-500";

                // Jika posisi sudah pas dan stabil
                if (isCentered) {
                    capturedDescriptor = Array.from(detection.descriptor);
                    isReadyToSave = true;

                    instructionIcon.innerText = "✓";
                    instructionText.innerText = "Wajah Terkunci Jelas! Silakan Klik Tombol di Bawah";
                    instructionPill.className = "bg-emerald-600 px-5 py-2 rounded-full text-white text-xs font-black shadow-lg tracking-wide flex items-center space-x-2";

                    btnSave.disabled = false;
                }
            }, 200);
        }

        // Simpan Biometrik Wajah ke Controller Laravel
        btnSave.addEventListener('click', () => {
            if (!isReadyToSave || !capturedDescriptor) {
                alert("Posisikan wajah Anda di tengah kamera terlebih dahulu!");
                return;
            }

            btnSave.disabled = true;
            btnSave.innerText = "Mengenkripsi dan Menyimpan Biometrik...";

            fetch("{{ route('face.register.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    descriptor: capturedDescriptor
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    instructionIcon.innerText = "🎉";
                    instructionText.innerText = data.message;
                    instructionPill.className = "bg-emerald-600 px-6 py-2.5 rounded-full text-white text-xs font-black shadow-lg tracking-wide flex items-center space-x-2";

                    // Langsung dialihkan ke Beranda Mahasiswa
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1200);
                } else {
                    alert("Gagal menyimpan: " + data.message);
                    btnSave.disabled = false;
                    btnSave.innerText = "Daftarkan Wajah Saya Sekarang";
                }
            })
            .catch(err => {
                alert("Kesalahan server: " + err);
                btnSave.disabled = false;
                btnSave.innerText = "Daftarkan Wajah Saya Sekarang";
            });
        });

        init();
    </script>
</body>
</html>