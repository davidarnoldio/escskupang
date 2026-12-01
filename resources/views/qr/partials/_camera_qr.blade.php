                        <!-- MODE 2: Camera Preview Box -->
                        <div x-show="inputSource === 'camera'" style="display: none;">
                            <div class="relative w-full bg-slate-950 rounded-2xl overflow-hidden min-h-[320px] flex items-center justify-center border border-slate-800">
                                <div id="reader" class="w-full"></div>
                                
                                <div x-show="!cameraActive" class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center text-slate-400 bg-slate-950">
                                    <svg class="w-16 h-16 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <p class="text-sm font-bold text-slate-300">Kamera Belum Aktif</p>
                                    <p class="text-xs text-slate-500 mt-1 max-w-xs">Klik tombol "Aktifkan Kamera" di atas untuk mulai memindai QR Code siswa atau guru</p>
                                </div>
                            </div>

                            <!-- Fallback Manual Input in Camera Mode -->
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <form @submit.prevent="submitManualNis()" class="flex flex-col sm:flex-row gap-2">
                                    <input x-model="manualNis" type="text" placeholder="Input manual NISN / GURU-1..." class="flex-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-red-500 focus:bg-white transition">
                                    <button type="submit" :disabled="loading" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-black rounded-xl text-xs transition cursor-pointer">
                                        <span x-text="loading ? 'Memproses...' : 'Proses Manual'"></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
