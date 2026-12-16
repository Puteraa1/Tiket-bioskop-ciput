<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-display font-extrabold text-2xl text-cinema-dark tracking-tight">
                    Pemindai Tiket Pintu Masuk
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Arahkan kamera ke QR Code E-Ticket pengunjung untuk verifikasi AES-256-CBC.
                </p>
            </div>
            <a href="{{ route('bookings.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50 transition shadow-xs">
                Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Area Kamera Scanner (Langsung Tampil) -->
            <div class="bg-white rounded-2xl border border-gray-150 shadow-sm overflow-hidden">
                <div class="bg-cinema-dark px-5 py-3 flex items-center justify-between">
                    <span class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <span id="status-dot" class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Kamera Pemindai QR
                    </span>
                    <span id="scanner-status" class="text-[11px] font-mono text-gray-300">Membuka kamera...</span>
                </div>

                <div class="p-4 space-y-3">
                    <!-- Wadah Kamera -->
                    <div id="qr-reader" class="w-full min-h-[280px] rounded-xl overflow-hidden border border-gray-200 bg-slate-900 flex items-center justify-center">
                        <p id="camera-loading" class="text-xs text-slate-400 text-center px-4">
                            Menghubungkan ke kamera...
                        </p>
                    </div>

                    <!-- Pesan Error & Tombol Retry (Hanya muncul jika auto-start gagal/diblokir) -->
                    <div id="camera-fallback" class="hidden space-y-2.5">
                        <div id="camera-error" class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-cinema-red font-medium"></div>
                        <button id="btn-retry-camera" type="button"
                            class="w-full py-2.5 px-4 bg-cinema-red text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-red-700 transition cursor-pointer">
                            Coba Aktifkan Kamera
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kartu Hasil Verifikasi -->
            <div id="result-card" class="hidden rounded-2xl border-2 shadow-md overflow-hidden transition-all duration-300">
                <div id="result-header" class="px-6 py-4 text-white flex items-center justify-between">
                    <div>
                        <h2 id="result-title" class="font-black text-lg tracking-tight uppercase"></h2>
                        <p id="result-message" class="text-xs opacity-90 mt-0.5"></p>
                    </div>
                    <span id="result-badge" class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-white/20"></span>
                </div>

                <div class="bg-white p-6 space-y-4">
                    <!-- Detail Kursi & Pengunjung -->
                    <div id="ticket-details" class="hidden space-y-4">
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">NOMOR KURSI</span>
                                <span id="res-seat" class="text-4xl font-black font-mono text-cinema-red"></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">PENGUNJUNG</span>
                                <span id="res-guest" class="text-base font-extrabold text-cinema-dark block"></span>
                                <span id="res-guest-type" class="text-xs text-gray-500"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs border-t border-gray-100 pt-3">
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 uppercase block">FILM / EVENT</span>
                                <span id="res-event" class="font-bold text-cinema-dark"></span>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-gray-400 uppercase block">JADWAL TAYANG</span>
                                <span id="res-time" class="font-bold text-cinema-dark"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak Verified Decrypted Payload -->
                    <div id="payload-box" class="hidden bg-green-50/80 border border-green-200 rounded-xl p-3">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-extrabold text-green-700 uppercase tracking-wider">
                                ✓ Verified Decrypted Payload (AES-256-CBC)
                            </span>
                            <span class="text-[10px] font-mono text-green-600">IV + CBC</span>
                        </div>
                        <pre id="res-payload" class="text-[11px] font-mono text-gray-700 overflow-x-auto"></pre>
                    </div>

                    <!-- Tombol Scan Berikutnya -->
                    <button id="btn-scan-again" type="button"
                        class="w-full py-3 bg-cinema-dark text-white font-bold text-sm rounded-xl hover:bg-slate-800 transition cursor-pointer">
                        Scan Tiket Berikutnya
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Library html5-qrcode via jsDelivr -->
    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const verifyUrl = "{{ route('scanner.verify') }}";
        const csrfToken = "{{ csrf_token() }}";

        const statusEl = document.getElementById('scanner-status');
        const statusDot = document.getElementById('status-dot');
        const cameraFallback = document.getElementById('camera-fallback');
        const cameraErrorEl = document.getElementById('camera-error');
        const btnRetryCamera = document.getElementById('btn-retry-camera');
        const resultCard = document.getElementById('result-card');
        const resultHeader = document.getElementById('result-header');
        const resultTitle = document.getElementById('result-title');
        const resultMessage = document.getElementById('result-message');
        const resultBadge = document.getElementById('result-badge');
        const resSeat = document.getElementById('res-seat');
        const ticketDetails = document.getElementById('ticket-details');
        const payloadBox = document.getElementById('payload-box');
        const btnScanAgain = document.getElementById('btn-scan-again');

        let html5QrCode = null;
        let isProcessing = false;
        let isCameraRunning = false;

        function resetStatusTextColor() {
            statusEl.classList.remove('text-green-400', 'text-blue-400', 'text-red-400');
            statusEl.classList.add('text-gray-300');
        }

        function showCameraError(msg) {
            cameraErrorEl.textContent = msg;
            cameraFallback.classList.remove('hidden');
            resetStatusTextColor();
            statusEl.textContent = 'Kamera gagal dibuka';
            statusDot.className = 'w-2 h-2 rounded-full bg-red-500';
        }

        function hideCameraError() {
            cameraFallback.classList.add('hidden');
        }

        async function startScanner() {
            hideCameraError();

            if (typeof Html5Qrcode === 'undefined') {
                showCameraError('Library scanner gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.');
                return;
            }

            if (!window.isSecureContext) {
                showCameraError('Akses kamera diblokir browser karena halaman tidak dibuka lewat HTTPS.');
                return;
            }

            if (isCameraRunning) return;

            const loadingEl = document.getElementById('camera-loading');
            if (loadingEl) loadingEl.remove();

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-reader");
            }

            resetStatusTextColor();
            statusEl.textContent = 'Meminta izin kamera...';
            const config = { fps: 10, qrbox: { width: 220, height: 220 } };

            try {
                await html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess);
                onCameraStarted();
            } catch (firstErr) {
                try {
                    const cameras = await Html5Qrcode.getCameras();
                    if (!cameras || cameras.length === 0) {
                        showCameraError('Kamera tidak ditemukan pada perangkat ini.');
                        return;
                    }
                    const backCam = cameras.find(c => /back|rear|belakang|environment/i.test(c.label)) || cameras[cameras.length - 1];
                    await html5QrCode.start(backCam.id, config, onScanSuccess);
                    onCameraStarted();
                } catch (secondErr) {
                    showCameraError('Izin kamera belum diberikan atau diblokir browser. Klik tombol di bawah lalu pilih "Izinkan".');
                }
            }
        }

        function onCameraStarted() {
            isCameraRunning = true;
            isProcessing = false;
            hideCameraError();
            resetStatusTextColor();
            statusEl.textContent = 'Kamera aktif — Arahkan ke QR';
            statusDot.className = 'w-2 h-2 rounded-full bg-green-400 animate-pulse';
        }

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;

            if (html5QrCode && isCameraRunning) {
                try { html5QrCode.pause(true); } catch (e) {}
            }

            verifyQrContent(decodedText);
        }

        function verifyQrContent(content) {
            resetStatusTextColor();
            statusEl.textContent = 'Memverifikasi ke server...';

            fetch(verifyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ qr_content: content })
            })
            .then(async response => {
                const data = await response.json();
                renderResult(data);
            })
            .catch(() => {
                renderResult({
                    status: 'invalid',
                    title: 'KONEKSI GAGAL',
                    message: 'Tidak dapat menghubungi server verifikasi.'
                });
            });
        }

        function renderResult(data) {
            resultCard.classList.remove('hidden', 'border-green-500', 'border-blue-500', 'border-red-500');
            resultHeader.classList.remove('bg-green-600', 'bg-blue-50', 'bg-cinema-red', 'text-white', 'text-blue-700', 'border-b', 'border-blue-200');
            resultBadge.classList.remove('bg-white/20', 'bg-blue-600', 'text-white');
            statusEl.classList.remove('text-gray-300', 'text-green-400', 'text-blue-400', 'text-red-400');
            resSeat.classList.remove('text-cinema-red', 'text-blue-600');

            if (data.status === 'valid') {
                resultCard.classList.add('border-green-500');
                resultHeader.classList.add('bg-green-600', 'text-white');
                resultBadge.classList.add('bg-white/20');
                resultBadge.textContent = 'VALID';
                statusEl.classList.add('text-green-400');
                statusEl.textContent = 'Tiket terverifikasi!';
                resSeat.classList.add('text-cinema-blue');
            } else if (data.status === 'already_used') {
                resultCard.classList.add('border-blue-500');
                resultHeader.classList.add('bg-blue-50', 'text-blue-700', 'border-b', 'border-blue-200');
                resultBadge.classList.add('bg-red-600', 'text-white');
                resultBadge.textContent = 'SUDAH DIPAKAI';
                statusEl.classList.add('text-blue-400');
                statusEl.textContent = 'Tiket sudah digunakan!';
                resSeat.classList.add('text-blue-600');
            } else {
                resultCard.classList.add('border-red-500');
                resultHeader.classList.add('bg-cinema-red', 'text-white');
                resultBadge.classList.add('bg-white/20');
                resultBadge.textContent = 'DITOLAK';
                statusEl.classList.add('text-red-400');
                statusEl.textContent = 'Verifikasi ditolak!';
                resSeat.classList.add('text-cinema-red');
            }

            resultTitle.textContent = data.title || 'HASIL VERIFIKASI';
            resultMessage.textContent = data.message || '';

            if (data.ticket) {
                ticketDetails.classList.remove('hidden');
                resSeat.textContent = data.ticket.seat_code;
                document.getElementById('res-guest').textContent = data.ticket.guest_name;
                document.getElementById('res-guest-type').textContent = data.ticket.guest_type;
                document.getElementById('res-event').textContent = data.ticket.event_title;
                document.getElementById('res-time').textContent = data.ticket.show_time;
            } else {
                ticketDetails.classList.add('hidden');
            }

            if (data.payload) {
                payloadBox.classList.remove('hidden');
                document.getElementById('res-payload').textContent = JSON.stringify(data.payload, null, 2);
            } else {
                payloadBox.classList.add('hidden');
            }

            resultCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        btnRetryCamera.addEventListener('click', startScanner);

        btnScanAgain.addEventListener('click', () => {
            resultCard.classList.add('hidden');
            isProcessing = false;
            resetStatusTextColor();

            if (html5QrCode && isCameraRunning) {
                statusEl.textContent = 'Kamera aktif — Arahkan ke QR';
                try { html5QrCode.resume(); } catch (e) {}
            } else {
                startScanner();
            }
        });

        // Otomatis nyalakan kamera begitu halaman dibuka
        document.addEventListener('DOMContentLoaded', startScanner);
    </script>
</x-app-layout>