<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    <span>Scan QR Code Presensi Siswa & Guru</span>
                </h2>
                <p class="text-xs font-semibold text-slate-500 mt-1">Mendukung Absensi 2 Tahap (Scan 1: Masuk & Scan 2: Pulang) Mandiri</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('face.enrollment') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition shadow-xs">
                    🧬 Daftar Wajah
                </a>
                <a href="{{ route('attendances.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                    ← Kembali ke Presensi
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Include html5-qrcode scanner & local face-api libraries -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="{{ asset('vendor/face-api/face-api.js') }}"></script>
    <script src="{{ asset('vendor/face-api/hybrid-face-helper.js') }}"></script>

    <div class="py-8" x-data="qrScannerApp()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Scanner Card (Hardware Barcode / Taffware & Camera) -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-200/80">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full animate-pulse" :class="inputSource === 'hardware' ? (scannerFocused ? 'bg-emerald-500' : 'bg-amber-500') : (inputSource === 'face_only' ? (faceOnlyActive ? 'bg-emerald-500' : 'bg-indigo-600') : (cameraActive ? 'bg-emerald-500' : 'bg-red-600'))"></span>
                                    <span x-text="inputSource === 'hardware' ? 'Terminal Barcode Scanner (Taffware / Hybrid)' : (inputSource === 'face_only' ? 'Absen Wajah Langsung (Tanpa Kartu QR)' : 'Kamera QR Scanner Terpadu')"></span>
                                </h3>
                                <p class="text-xs text-slate-400 font-medium mt-0.5">Mendukung Taffware + Wajah 1:1 (Hybrid), Absen Wajah Tanpa QR, maupun Kamera QR</p>
                            </div>
                            <button x-show="inputSource === 'camera'" @click="toggleCamera()" type="button" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-black rounded-xl transition cursor-pointer flex items-center gap-1.5 shadow-sm self-start sm:self-auto">
                                <span x-text="cameraActive ? '⏹ Matikan Kamera' : '🎥 Aktifkan Kamera'"></span>
                            </button>
                            <button x-show="inputSource === 'face_only'" @click="toggleFaceOnlyCamera()" type="button" class="px-3.5 py-2 text-white text-xs font-black rounded-xl transition cursor-pointer flex items-center gap-1.5 shadow-sm self-start sm:self-auto"
                                    :class="faceOnlyActive ? 'bg-rose-600 hover:bg-rose-700' : 'bg-indigo-600 hover:bg-indigo-700'">
                                <span x-text="faceOnlyActive ? '⏹ Matikan Kamera Wajah' : '🎥 Aktifkan Kamera Wajah'"></span>
                            </button>
                        </div>

                        <!-- Input Source Tabs: Taffware Hybrid vs Face-Only (Tanpa QR) vs Camera QR -->
                        <div class="mb-3 p-1 bg-slate-100 rounded-2xl grid grid-cols-1 sm:grid-cols-3 gap-1 border border-slate-200/80">
                            <button type="button" @click="setInputSource('hardware')"
                                class="py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer flex items-center justify-center gap-1.5"
                                :class="inputSource === 'hardware' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                                <span>🔌</span>
                                <span>Taffware / Hybrid QR</span>
                            </button>
                            <button type="button" @click="setInputSource('face_only')"
                                class="py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer flex items-center justify-center gap-1.5"
                                :class="inputSource === 'face_only' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                                <span>👤</span>
                                <span>Absen Wajah (Tanpa QR)</span>
                            </button>
                            <button type="button" @click="setInputSource('camera')"
                                class="py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer flex items-center justify-center gap-1.5"
                                :class="inputSource === 'camera' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                                <span>🎥</span>
                                <span>Kamera QR</span>
                            </button>
                        </div>

                        <!-- Mode Selector: Scan Masuk vs Scan Pulang -->
                        <div class="mb-4 p-1.5 bg-slate-100 rounded-2xl grid grid-cols-2 gap-1.5 border border-slate-200/80">
                            <button type="button" @click="setScanMode('masuk')"
                                class="py-2.5 px-4 rounded-xl text-xs font-black transition cursor-pointer flex items-center justify-center gap-2"
                                :class="scanMode === 'masuk' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                                <span>☀️</span>
                                <span>Scan Absen Masuk</span>
                            </button>
                            <button type="button" @click="setScanMode('pulang')"
                                class="py-2.5 px-4 rounded-xl text-xs font-black transition cursor-pointer flex items-center justify-center gap-2"
                                :class="scanMode === 'pulang' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60'">
                                <span>🏠</span>
                                <span>Scan Absen Pulang</span>
                            </button>
                        </div>

                        <!-- Prominent Live Notification Banner (Always visible right inside scanner card) -->
                        <div x-show="lastResult" x-transition class="mb-4 p-4 rounded-2xl border-2 flex items-start gap-3 shadow-xs"
                             :class="!lastResult?.success ? 'bg-rose-50 border-rose-300 text-rose-950' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'bg-orange-50 border-orange-300 text-orange-950' : (lastResult?.scan_type === 'pulang' ? 'bg-indigo-50 border-indigo-300 text-indigo-950' : (lastResult?.attendance?.is_late ? 'bg-amber-50 border-amber-300 text-amber-950' : 'bg-emerald-50 border-emerald-300 text-emerald-950')))">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-base font-black shrink-0"
                                 :class="!lastResult?.success ? 'bg-rose-600 text-white' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'bg-orange-500 text-white' : (lastResult?.scan_type === 'pulang' ? 'bg-indigo-600 text-white' : (lastResult?.attendance?.is_late ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white')))">
                                <span x-text="!lastResult?.success ? '✕' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? '🏃' : (lastResult?.scan_type === 'pulang' ? '🏠' : (lastResult?.attendance?.is_late ? '⚠️' : '✓')))"></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs sm:text-sm font-black"
                                   x-text="lastResult?.title || (!lastResult?.success ? 'Presensi Ditolak!' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'Presensi PULANG AWAL Dicatat!' : (lastResult?.scan_type === 'pulang' ? 'Presensi PULANG Berhasil!' : (lastResult?.attendance?.is_late ? 'Presensi MASUK (TERLAMBAT)!' : 'Presensi MASUK (Tepat Waktu)!'))))"></p>
                                <p class="text-xs font-semibold mt-0.5 leading-snug" x-text="lastResult?.message"></p>
                            </div>
                            <button type="button" @click="lastResult = null" class="text-xs font-black opacity-60 hover:opacity-100 px-1.5 py-0.5 cursor-pointer">✕</button>
                        </div>

                        @include('qr.partials._hardware_hybrid')

                        @include('qr.partials._face_only')

                        @include('qr.partials._camera_qr')
                </div>

                @include('qr.partials._result_and_activity')
    </div>

    @include('qr.partials._scanner_script')
</x-app-layout>
