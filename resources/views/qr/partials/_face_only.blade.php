                        <!-- MODE 3: Face-Only Attendance (Tanpa Kartu QR) -->
                        <div x-show="inputSource === 'face_only'" style="display: none;" class="space-y-4">
                            <div class="relative w-full bg-slate-950 rounded-2xl overflow-hidden aspect-video flex items-center justify-center border-2 transition"
                                 :class="faceOnlyActive ? 'border-indigo-500' : 'border-slate-800'">
                                <video x-ref="faceOnlyVideo" autoplay muted playsinline class="w-full h-full object-cover transform -scale-x-100" x-show="faceOnlyActive"></video>

                                <div x-show="!faceOnlyActive" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center text-slate-400 bg-slate-950">
                                    <div class="text-5xl mb-3">👤</div>
                                    <p class="text-sm font-bold text-slate-200">Absen Wajah Tanpa Kartu QR</p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-sm">Jika siswa/guru lupa membawa kartu QR, klik tombol <strong>"Aktifkan Kamera Wajah"</strong> di atas — wajah akan dikenali otomatis dan langsung dicatat Masuk / Pulang.</p>
                                </div>

                                <div x-show="faceOnlyActive" class="absolute bottom-3 left-3 right-3 flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-xl bg-slate-900/80 backdrop-blur-xs text-xs text-white font-bold">
                                    <span x-text="faceOnlyStatusText"></span>
                                    <span class="px-2 py-0.5 rounded-md bg-indigo-500/30 border border-indigo-400/50 text-[10px] font-black"
                                          x-text="registeredFaces.length + ' Wajah Terdaftar'"></span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 p-3.5 rounded-2xl bg-indigo-50/60 border border-indigo-200/80 text-xs">
                                <div class="text-indigo-900 font-semibold">
                                    <span>Mode aktif saat ini: </span>
                                    <strong x-text="scanMode === 'pulang' ? '🏠 ABSEN PULANG' : '☀️ ABSEN MASUK'"></strong>
                                    <span class="text-indigo-700 text-[11px] block mt-0.5">Hadapkan wajah 1 orang ke kamera (~1 detik), sistem otomatis mencatat presensi dengan jeda 5 detik per orang.</span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" x-show="faceOnlyActive" @click="scanFaceOnlyOnce()" :disabled="loading || !faceModelReady"
                                            class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-[11px] font-black transition cursor-pointer shadow-xs">
                                        📸 Scan Sekarang
                                    </button>
                                    <button type="button" @click="loadRegisteredFaces(true)"
                                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-[11px] font-black transition cursor-pointer">
                                        🔄 Muat Ulang Data Wajah
                                    </button>
                                </div>
                            </div>
                        </div>

