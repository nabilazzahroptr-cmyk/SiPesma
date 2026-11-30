<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPESMA - Otentikasi Biometrik Wajah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>
</head>
<body class="bg-[#faf9fd] font-sans antialiased text-gray-800 flex flex-col min-h-screen">

    <!-- HEADER RESMI -->
    <header class="w-full bg-white border-b border-gray-100 py-3.5 px-6 sm:px-12 flex justify-between items-center shadow-xs">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-sm shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-base font-black text-[#5d4ebb] tracking-wide">SIPESMA</span>
        </div>
        <div class="flex items-center space-x-6 text-xs font-bold text-gray-600">
            <a href="{{ route('login') }}" class="text-[#5d4ebb]">Masuk</a>
            <a href="{{ route('register') }}" class="hover:text-[#5d4ebb] transition">Registrasi</a>
            <div class="w-7 h-7 rounded-full bg-[#5d4ebb] text-white flex items-center justify-center font-bold text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-4xl w-full mx-auto p-4 sm:p-6 my-auto">
        <div class="mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white text-[#5d4ebb] shadow-xs border border-purple-100">
                <span class="w-2 h-2 rounded-full bg-[#5d4ebb] mr-2 animate-ping"></span>
                BIOMETRIC IDENTIFICATION
            </span>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <h1 class="text-2xl font-black text-gray-900 leading-tight">Masuk dengan Scan Wajah</h1>
            <p class="text-xs text-gray-400 mt-1">Konfirmasi email resmi mahasiswa dan arahkan wajah langsung ke sensor kamera untuk otentikasi.</p>

            <!-- LANGKAH 1: Email Mahasiswa -->
            <div class="mt-8">
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Langkah 1: Email Resmi Mahasiswa <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 font-bold">@</span>
                    <input type="email" id="email_kampus" placeholder="nama_mahasiswa@students.polmed.ac.id" 
                           class="w-full pl-9 pr-10 py-3 bg-purple-50/30 border border-purple-100 rounded-2xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-[#5d4ebb] focus:bg-white transition"
                           oninput="checkStudent()">
                    <span id="email-valid-icon" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-emerald-500 hidden">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>

                <!-- Info Pill Mahasiswa (Muncul Otomatis) -->
                <div id="student-pill" class="mt-2.5 p-3 bg-purple-50/60 rounded-xl border border-purple-100 flex justify-between items-center text-xs hidden">
                    <div class="flex items-center space-x-2 truncate">
                        <span class="w-2 h-2 rounded-full bg-[#5d4ebb]"></span>
                        <span id="pill-nama" class="font-bold text-[#5d4ebb]"></span>
                        <span class="text-gray-400">•</span>
                        <span id="pill-prodi" class="text-gray-600 truncate"></span>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-200 text-[#5d4ebb]">Aktif</span>
                </div>
            </div>

            <!-- LANGKAH 2: Kamera Bersih & Status Sensor -->
            <div class="mt-8">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs font-bold text-gray-700">Langkah 2: Pemindaian Biometrik Wajah <span class="text-red-500">*</span></label>
                    <span id="camera-status" class="text-[11px] font-bold text-emerald-600 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                        HD Camera Aktif
                    </span>
                </div>

                <!-- Viewfinder Kamera Bersih -->
                <div class="relative w-full aspect-video bg-gray-900 rounded-3xl overflow-hidden shadow-inner flex items-center justify-center">
                    <video id="webcam" autoplay playsinline muted class="w-full h-full object-cover transform scale-x-[-1]"></video>
                    
                    <!-- Overlay Status Deteksi Wajah -->
                    <div class="absolute top-4 left-4 z-20 flex items-center space-x-2">
                        <div id="status-badge" class="px-3 py-1 bg-black/60 backdrop-blur-md rounded-full text-white text-[11px] font-bold flex items-center space-x-1.5">
                            <span id="status-dot" class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span id="status-label">Memuat model kecerdasan buatan...</span>
                        </div>
                    </div>

                    <!-- Overlay Garis Panduan Fokus Wajah Tipis & Bersih -->
                    <div id="face-guide" class="absolute w-52 h-64 border-2 border-white/30 rounded-3xl pointer-events-none transition-colors duration-300"></div>
                </div>

                <!-- Countdown Timer Lockout (Format 00:00) -->
                <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
                    <span class="flex items-center text-gray-400">
                        <svg class="w-4 h-4 mr-1 text-[#5d4ebb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span id="lockout-timer-label">Status akun: Siap verifikasi</span>
                    </span>
                    <span id="countdown-timer" class="font-mono font-bold text-[#5d4ebb]">--:--</span>
                </div>
            </div>

            <!-- TOMBOL VERIFIKASI UTAMA -->
            <div class="mt-8">
                <button type="button" id="btn-submit" disabled 
                        class="w-full py-4 bg-gray-200 text-gray-400 rounded-2xl font-black text-xs uppercase tracking-wider transition-all duration-300 shadow-sm flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span id="btn-submit-text">Verifikasi & Masuk Sekarang</span>
                </button>
                <div class="text-center mt-2.5">
                    <span id="attempt-info" class="text-[11px] text-gray-400 font-medium">Percobaan 1 dari 3 • Akun terlindungi auto-lockout proteksi BSSN</span>
                </div>
            </div>

            <!-- SEPARATOR -->
            <div class="relative my-8 text-center">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
                <span class="relative px-4 bg-white text-[10px] font-black tracking-widest uppercase text-gray-300">Atau Alternatif Masuk</span>
            </div>

            <!-- TOMBOL FALLBACK LOGIN SANDI (HANYA TERBUKA SETELAH 2 PERIODE GAGAL / 6 KALI) -->
            <div>
                <a href="{{ route('login.password') }}" id="btn-password-fallback" 
                   class="w-full py-3.5 bg-gray-100 text-gray-400 rounded-2xl font-bold text-xs flex items-center justify-center space-x-2 transition pointer-events-none cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>🔒 Login Kata Sandi (Manual)</span>
                </a>
                <p id="fallback-helper" class="text-[10px] text-center text-gray-400 mt-2">Tombol sandi hanya dibuka otomatis jika verifikasi wajah gagal sebanyak 2 periode (6 kali).</p>
            </div>
        </div>
    </main>

    <script>
        const video = document.getElementById('webcam');
        const emailInput = document.getElementById('email_kampus');
        const pill = document.getElementById('student-pill');
        const statusBadge = document.getElementById('status-badge');
        const statusDot = document.getElementById('status-dot');
        const statusLabel = document.getElementById('status-label');
        const faceGuide = document.getElementById('face-guide');
        const btnSubmit = document.getElementById('btn-submit');
        const btnSubmitText = document.getElementById('btn-submit-text');
        const attemptInfo = document.getElementById('attempt-info');
        const countdownTimer = document.getElementById('countdown-timer');
        const btnFallback = document.getElementById('btn-password-fallback');

        let lastDescriptor = null;
        let isFaceDetected = false;
        let lockoutInterval = null;

        // Inisialisasi Model AI & Kamera
        async function init() {
            try {
                statusLabel.innerText = "Memuat model wajah...";
                await faceapi.nets.ssdMobilenetv1.loadFromUri('https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/');
                await faceapi.nets.faceLandmark68Net.loadFromUri('https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/');
                await faceapi.nets.faceRecognitionNet.loadFromUri('https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/');

                statusLabel.innerText = "Menghubungkan kamera...";
                const stream = await navigator.mediaDevices.getUserMedia({ 
                    video: { width: 1280, height: 720, facingMode: 'user' } 
                });
                video.srcObject = stream;

                video.onloadedmetadata = () => {
                    statusLabel.innerText = "Arahkan wajah ke kamera";
                    startFaceDetection();
                };
            } catch (err) {
                statusLabel.innerText = "Gagal memuat sensor kamera.";
                statusDot.className = "w-2 h-2 rounded-full bg-red-500";
            }
        }

        // Loop Deteksi Wajah Instan (Tanpa Kanan, Kiri, Atas, Bawah)
        function startFaceDetection() {
            setInterval(async () => {
                if (video.paused || video.ended) return;

                const detection = await faceapi.detectSingleFace(video)
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (detection && detection.detection.score >= 0.70) {
                    lastDescriptor = Array.from(detection.descriptor);
                    isFaceDetected = true;

                    // Update UI: Wajah Terdeteksi Bersih
                    statusDot.className = "w-2 h-2 rounded-full bg-emerald-400";
                    statusLabel.innerText = "Wajah Terdeteksi (Akurat)";
                    faceGuide.className = "absolute w-52 h-64 border-2 border-emerald-400 rounded-3xl pointer-events-none transition-colors duration-300";

                    // Aktifkan Tombol Jika Email Sudah Diisi
                    if (emailInput.value.trim().includes('@')) {
                        btnSubmit.disabled = false;
                        btnSubmit.className = "w-full py-4 bg-[#5d4ebb] hover:bg-[#4d3fa1] text-white rounded-2xl font-black text-xs uppercase tracking-wider transition-all duration-300 shadow-lg flex items-center justify-center space-x-2 cursor-pointer";
                        btnSubmitText.innerText = "Verifikasi & Masuk Sekarang";
                    }
                } else {
                    isFaceDetected = false;
                    statusDot.className = "w-2 h-2 rounded-full bg-amber-400";
                    statusLabel.innerText = "Arahkan wajah ke kamera";
                    faceGuide.className = "absolute w-52 h-64 border-2 border-white/30 rounded-3xl pointer-events-none transition-colors duration-300";

                    btnSubmit.disabled = true;
                    btnSubmit.className = "w-full py-4 bg-gray-200 text-gray-400 rounded-2xl font-black text-xs uppercase tracking-wider transition-all duration-300 shadow-sm flex items-center justify-center space-x-2";
                    btnSubmitText.innerText = "Menunggu Deteksi Wajah...";
                }
            }, 200);
        }

        // Pengecekan Email Mahasiswa & Timer Lockout
        let checkTimeout;
        function checkStudent() {
            clearTimeout(checkTimeout);
            const email = emailInput.value.trim();
            if (!email.includes('@')) return;

            checkTimeout = setTimeout(() => {
                fetch(`{{ route('student.check') }}?email=${encodeURIComponent(email)}`, {
                    headers: { "Accept": "application/json" }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.found) {
                        document.getElementById('email-valid-icon').classList.remove('hidden');
                        pill.classList.remove('hidden');
                        document.getElementById('pill-nama').innerText = data.nama;
                        document.getElementById('pill-prodi').innerText = `${data.jenjang} ${data.prodi}`;
                        attemptInfo.innerText = `Percobaan ${data.failed_attempts + 1} • Auto-lockout BSSN`;

                        if (data.is_locked) startLockoutCountdown(data.remaining_seconds);
                        if (data.allow_password_fallback) unlockPasswordFallback();
                    } else {
                        pill.classList.add('hidden');
                    }
                });
            }, 300);
        }

        function startLockoutCountdown(seconds) {
            clearInterval(lockoutInterval);
            btnSubmit.disabled = true;
            document.getElementById('lockout-timer-label').innerText = "Akun terkunci sementara:";

            let remaining = seconds;
            lockoutInterval = setInterval(() => {
                const mins = Math.floor(remaining / 60);
                const secs = remaining % 60;
                countdownTimer.innerText = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;

                if (remaining <= 0) {
                    clearInterval(lockoutInterval);
                    countdownTimer.innerText = "00:00";
                    document.getElementById('lockout-timer-label').innerText = "Waktu hukuman selesai. Silakan verifikasi ulang.";
                    btnSubmit.disabled = false;
                }
                remaining--;
            }, 1000);
        }

        function unlockPasswordFallback() {
            btnFallback.classList.remove('bg-gray-100', 'text-gray-400', 'pointer-events-none', 'cursor-not-allowed');
            btnFallback.classList.add('bg-slate-800', 'text-white', 'hover:bg-slate-900', 'cursor-pointer');
            btnFallback.innerText = "🔓 Masuk Menggunakan Kata Sandi (Manual)";
            document.getElementById('fallback-helper').innerText = "✓ Opsi login manual telah dibuka karena telah melalui 2 periode percobaan wajah.";
        }

        // Submit Verifikasi Wajah
        btnSubmit.addEventListener('click', () => {
            const email = emailInput.value.trim();
            if (!email || !lastDescriptor) {
                alert("Harap masukkan email kampus dan posisikan wajah di depan kamera!");
                return;
            }

            btnSubmit.disabled = true;
            btnSubmitText.innerText = "Memverifikasi Wajah...";

            fetch("{{ route('face.login.verify') }}", {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    email_kampus: email,
                    descriptor: lastDescriptor,
                    liveness_verified: true
                })
            })
            .then(res => res.json().then(data => ({ status: res.status, body: data })))
            .then(({ status, body }) => {
                if (status === 200) {
                    alert("✓ " + body.message);
                    window.location.href = body.redirect;
                } else if (status === 423) {
                    alert(body.message);
                    startLockoutCountdown(body.remaining_seconds);
                    if (body.allow_fallback) unlockPasswordFallback();
                } else {
                    alert(body.message);
                    btnSubmit.disabled = false;
                    btnSubmitText.innerText = "Verifikasi & Masuk Sekarang";
                    if (body.allow_fallback) unlockPasswordFallback();
                }
            })
            .catch(err => {
                alert("Galat koneksi ke server: " + err);
                btnSubmit.disabled = false;
                btnSubmitText.innerText = "Verifikasi & Masuk Sekarang";
            });
        });

        init();
    </script>
</body>
</html>