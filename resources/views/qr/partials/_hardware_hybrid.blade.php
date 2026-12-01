                        <!-- MODE 1: Hardware Scanner / HP Android Barcode-to-PC View -->
                        <div x-show="inputSource === 'hardware'" class="space-y-4">
                            <div @click="focusScannerInput()"
                                 class="cursor-pointer rounded-2xl border-2 border-dashed p-6 transition"
                                 :class="scannerFocused ? 'border-emerald-400 bg-emerald-50/60' : 'border-amber-400 bg-amber-50/70'">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow-xs shrink-0"
                                             :class="scannerFocused ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white'">
                                            <span x-text="scannerFocused ? '📡' : '🖱️'"></span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black"
                                               :class="scannerFocused ? 'text-emerald-950' : 'text-amber-950'"
                                               x-text="scannerFocused ? 'Scanner Siap — Silakan Scan Kartu / Barcode' : 'Fokus Input Lepas — Klik Kotak Ini untuk Mengaktifkan'">
                                            </p>
                                            <p class="text-xs font-medium mt-0.5"
                                               :class="scannerFocused ? 'text-emerald-800' : 'text-amber-800'">
                                                Alat Taffware / aplikasi HP otomatis mengirim kode + tombol Enter ke kolom di bawah.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <label @click.stop class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/90 border border-indigo-200 text-[11px] font-bold text-indigo-800 cursor-pointer select-none">
                                            <input type="checkbox" x-model="hybridFaceEnabled" @change="onToggleHybrid()" class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500">
                                            <span>🛡️ Mode Hybrid (Wajah 1:1)</span>
                                        </label>
                                        <label @click.stop class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/90 border border-slate-200 text-[11px] font-bold text-slate-700 cursor-pointer select-none">
                                            <input type="checkbox" x-model="autoFocusLock" @change="if (autoFocusLock) focusScannerInput()" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                            <span>Kunci Fokus Otomatis</span>
                                        </label>
                                    </div>
                                </div>

                                <form @submit.prevent="submitManualNis()" class="flex flex-col sm:flex-row gap-2.5">
                                    <div class="relative flex-1">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                        </div>
                                        <input x-ref="scannerInput"
                                               x-model="manualNis"
                                               @focus="scannerFocused = true"
                                               @blur="scannerFocused = false"
                                               type="text"
                                               autocomplete="off"
                                               placeholder="Arahkan kursor / tembak barcode ke sini (NISN Siswa, GURU-1, Email)..."
                                               class="w-full pl-11 pr-4 py-3.5 bg-white border-2 border-slate-200 rounded-xl text-sm sm:text-base font-mono font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition shadow-2xs"
                                               autofocus>
                                    </div>
                                    <button type="submit" :disabled="loading" class="px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-black rounded-xl text-xs sm:text-sm transition cursor-pointer flex items-center justify-center gap-2 shadow-sm shrink-0">
                                        <span x-text="loading ? 'Memproses...' : 'Proses Scan ↵'"></span>
                                    </button>
                                </form>
                            </div>

                            <!-- Hybrid 1:1 Face Verification Panel -->
                            <div x-show="hybridFaceEnabled" x-transition class="rounded-2xl border border-indigo-200/80 bg-indigo-50/40 p-4 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full" :class="faceCameraActive ? (faceModelReady ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500 animate-pulse') : 'bg-slate-400'"></span>
                                        <div>
                                            <p class="text-xs font-black text-indigo-950">Kamera Verifikasi Wajah 1:1 (Mode Hybrid)</p>
                                            <p class="text-[11px] text-indigo-700 font-medium" x-text="faceCameraActive ? (faceModelReady ? 'Siap mencocokkan wajah otomatis setelah scan kartu QR' : 'Memuat model AI wajah lokal...') : 'Aktifkan kamera agar verifikasi wajah 1:1 berjalan instan saat scan kartu'"></p>
                                        </div>
                                    </div>
                                    <button type="button" @click="toggleFaceCamera()"
                                            class="px-3.5 py-1.5 rounded-xl text-[11px] font-black transition cursor-pointer shadow-xs self-start sm:self-auto"
                                            :class="faceCameraActive ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white'">
                                        <span x-text="faceCameraActive ? '⏹ Matikan Kamera Wajah' : '🎥 Aktifkan Kamera Wajah'"></span>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                    <!-- Compact Webcam Preview -->
                                    <div class="sm:col-span-5 relative bg-slate-950 rounded-xl overflow-hidden aspect-video flex items-center justify-center border border-slate-800">
                                        <video x-ref="faceVideo" autoplay muted playsinline class="w-full h-full object-cover transform -scale-x-100" x-show="faceCameraActive"></video>
                                        <div x-show="!faceCameraActive" class="text-center p-3 text-slate-400">
                                            <p class="text-xs font-bold text-slate-300">Kamera Wajah Standby</p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Otomatis aktif saat verifikasi kartu</p>
                                        </div>
                                        <div x-show="faceCheckState === 'checking'" class="absolute inset-0 border-4 border-amber-400 rounded-xl pointer-events-none animate-pulse"></div>
                                    </div>

                                    <!-- Live Verification Status Box -->
                                    <div class="sm:col-span-7 space-y-2.5">
                                        <template x-if="!pendingFace">
                                            <div class="p-3.5 rounded-xl bg-white border border-indigo-100 text-xs text-slate-600 space-y-1.5">
                                                <p class="font-extrabold text-slate-800">Alur Mode Hybrid:</p>
                                                <p class="text-[11px]">1. Scan kartu QR via <strong>Taffware / HP Barcode-to-PC</strong>.</p>
                                                <p class="text-[11px]">2. Jika wajah terdaftar, kamera langsung verifikasi <strong>1:1</strong>.</p>
                                                <p class="text-[11px]">3. Jika belum rekam wajah, presensi QR <strong>tetap diterima</strong> dengan peringatan.</p>
                                                <div class="pt-1.5">
                                                    <button type="button" @click="setInputSource('face_only')"
                                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-black transition cursor-pointer">
                                                        <span>👤 Lupa Bawa Kartu QR? Absen Lewat Wajah Saja →</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                        <template x-if="pendingFace">
                                            <div class="p-3.5 rounded-xl border space-y-2.5"
                                                 :class="faceCheckState === 'failed' ? 'bg-rose-50 border-rose-300' : 'bg-white border-indigo-200'">
                                                <div class="flex items-center justify-between gap-2">
                                                    <div>
                                                        <p class="text-xs font-black text-slate-900" x-text="pendingFace.person.nama"></p>
                                                        <p class="text-[10px] text-slate-500 font-semibold" x-text="pendingFace.person.kelas + ' • ' + pendingFace.person.identifier"></p>
                                                    </div>
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black"
                                                          :class="faceCheckState === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-900'"
                                                          x-text="faceCheckState === 'failed' ? 'TIDAK COCOK' : 'MEMERIKSA...'"></span>
                                                </div>

                                                <p class="text-xs font-bold"
                                                   :class="faceCheckState === 'failed' ? 'text-rose-800' : 'text-indigo-800'"
                                                   x-text="faceCheckMessage"></p>

                                                <div x-show="faceCheckState === 'failed'" class="flex flex-wrap gap-2 pt-1">
                                                    <button type="button" @click="runPendingFaceCheck()"
                                                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-lg text-[11px] transition cursor-pointer">
                                                        🔄 Cek Wajah Lagi
                                                    </button>
                                                    <button type="button" @click="overrideAdminAttendance()"
                                                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-black rounded-lg text-[11px] transition cursor-pointer">
                                                        ⚡ Tetap Terima (Override Admin)
                                                    </button>
                                                    <button type="button" @click="cancelPendingFace()"
                                                            class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-lg text-[11px] transition cursor-pointer">
                                                        ✕ Batalkan
                                                    </button>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Guide Card for Cara 1 (Android Barcode-to-PC & Taffware) -->
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-1.5">
                                <p class="font-extrabold text-slate-800 flex items-center gap-1.5">
                                    <span>📱 Panduan Pakai HP Android sebagai Pengganti Taffware (Cara 1):</span>
                                </p>
                                <ol class="list-decimal list-inside space-y-1 text-[11px] font-medium text-slate-600">
                                    <li>Install aplikasi <strong>Barcode to PC / Wireless Barcode Scanner</strong> di HP Android dan server/client-nya di Laptop (dalam 1 Wi-Fi / Bluetooth yang sama).</li>
                                    <li>Pastikan pengaturan output scanner mengirim akhiran tombol <strong>Enter (CR/LF)</strong> setelah hasil scan.</li>
                                    <li>Biarkan halaman ini terbuka di Laptop — dengan <strong>Kunci Fokus Otomatis</strong> aktif, setiap hasil scan dari HP langsung diproses tanpa perlu menyentuh mouse.</li>
                                </ol>
                            </div>
                        </div>

