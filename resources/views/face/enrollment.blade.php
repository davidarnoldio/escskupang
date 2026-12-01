<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    <span>🧬</span>
                    <span>Pendaftaran Wajah (Biometrik Hybrid)</span>
                </h2>
                <p class="text-xs font-semibold text-slate-500 mt-1">Rekam 1–3 sampel wajah Siswa & Guru untuk verifikasi 1:1 bersama Scanner QR Taffware</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('qr.scan') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition shadow-xs">
                    ← Kembali ke Scanner QR
                </a>
            </div>
        </div>
    </x-slot>

    <script src="{{ asset('vendor/face-api/face-api.js') }}"></script>
    <script src="{{ asset('vendor/face-api/hybrid-face-helper.js') }}"></script>

    <div class="py-8" x-data="faceEnrollmentApp({
        students: {{ json_encode($students) }},
        teachers: {{ json_encode($teachers) }},
        preselectType: {{ json_encode($preselectType) }},
        preselectId: {{ json_encode($preselectId) }},
        saveUrl: {{ json_encode(route('face.enrollment.save', [], false)) }},
        deleteUrl: {{ json_encode(route('face.enrollment.delete', [], false)) }},
        csrfToken: {{ json_encode(csrf_token()) }}
    })">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Left: Searchable List of Students & Teachers -->
                <div class="lg:col-span-5 bg-white rounded-3xl shadow-xs border border-slate-200/80 p-5 flex flex-col max-h-[760px]">
                    <div class="flex gap-2 mb-3">
                        <button type="button" @click="activeTab = 'student'"
                                class="flex-1 py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer"
                                :class="activeTab === 'student' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                            🎒 Siswa (<span x-text="registeredCount('student')"></span>/<span x-text="students.length"></span>)
                        </button>
                        <button type="button" @click="activeTab = 'teacher'"
                                class="flex-1 py-2 px-3 rounded-xl text-xs font-black transition cursor-pointer"
                                :class="activeTab === 'teacher' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                            👨‍🏫 Guru (<span x-text="registeredCount('teacher')"></span>/<span x-text="teachers.length"></span>)
                        </button>
                    </div>

                    <div class="mb-3">
                        <input type="text" x-model="search" placeholder="Cari nama, NISN, atau kelas..."
                               class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-red-500 focus:bg-white transition">
                    </div>

                    <div class="flex-1 overflow-y-auto divide-y divide-slate-100 pr-1">
                        <template x-for="person in filteredList" :key="person.type + '-' + person.id">
                            <button type="button" @click="selectPerson(person)"
                                    class="w-full text-left py-2.5 px-3 rounded-xl flex items-center justify-between gap-2 transition cursor-pointer"
                                    :class="selected && selected.type === person.type && selected.id === person.id ? 'bg-red-50 border border-red-200' : 'hover:bg-slate-50'">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full font-black text-[10px] flex items-center justify-center shrink-0"
                                         :class="person.has_face ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600'"
                                         x-text="person.nama.substring(0, 2).toUpperCase()"></div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-slate-900 truncate" x-text="person.nama"></p>
                                        <p class="text-[10px] text-slate-400 font-medium truncate" x-text="person.sublabel + ' • ' + person.identifier"></p>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    <span x-show="person.has_face" class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        ✓ <span class="ml-0.5" x-text="person.sample_count + 'x'"></span>
                                    </span>
                                    <span x-show="!person.has_face" class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        Belum
                                    </span>
                                </div>
                            </button>
                        </template>
                        <div x-show="filteredList.length === 0" class="py-10 text-center text-xs text-slate-400 font-semibold">
                            Data tidak ditemukan.
                        </div>
                    </div>
                </div>

                <!-- Right: Webcam Capture Studio -->
                <div class="lg:col-span-7 bg-white rounded-3xl shadow-xs border border-slate-200/80 p-6 space-y-5">
                    <template x-if="!selected">
                        <div class="py-24 text-center space-y-2">
                            <div class="text-4xl">🧬</div>
                            <p class="text-sm font-extrabold text-slate-700">Pilih Siswa atau Guru di Sebelah Kiri</p>
                            <p class="text-xs text-slate-400 max-w-sm mx-auto">Pilih salah satu siswa atau guru untuk mulai merekam 1–3 sampel wajah lewat webcam.</p>
                        </div>
                    </template>

                    <template x-if="selected">
                        <div class="space-y-5">
                            <!-- Selected Person Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white font-black text-sm flex items-center justify-center shrink-0"
                                         x-text="selected.nama.substring(0, 2).toUpperCase()"></div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-extrabold text-base text-slate-900" x-text="selected.nama"></h3>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase"
                                                  :class="selected.type === 'teacher' ? 'bg-purple-100 text-purple-900' : 'bg-slate-100 text-slate-700'"
                                                  x-text="selected.type === 'teacher' ? 'Guru' : 'Siswa'"></span>
                                        </div>
                                        <p class="text-xs text-slate-500 font-medium" x-text="selected.sublabel + ' • ' + selected.identifier"></p>
                                        <p class="text-[11px] font-bold mt-0.5"
                                           :class="selected.has_face ? 'text-emerald-600' : 'text-amber-600'"
                                           x-text="selected.has_face ? ('✓ Wajah terdaftar (' + selected.sample_count + ' sampel)' + (selected.registered_at ? ' • ' + selected.registered_at : '')) : '⚠️ Belum ada data wajah tersimpan'"></p>
                                    </div>
                                </div>
                                <button type="button" @click="toggleCamera()"
                                        class="px-4 py-2 rounded-xl text-xs font-black transition cursor-pointer shadow-xs self-start sm:self-auto"
                                        :class="cameraActive ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-slate-900 hover:bg-slate-800 text-white'">
                                    <span x-text="cameraActive ? '⏹ Matikan Kamera' : '🎥 Aktifkan Kamera'"></span>
                                </button>
                            </div>

                            <!-- Status / Feedback Banner -->
                            <div x-show="feedback" x-transition class="p-3.5 rounded-2xl text-xs font-bold border"
                                 :class="feedbackType === 'success' ? 'bg-emerald-50 text-emerald-900 border-emerald-200' : (feedbackType === 'error' ? 'bg-rose-50 text-rose-900 border-rose-200' : 'bg-sky-50 text-sky-900 border-sky-200')"
                                 x-text="feedback"></div>

                            <!-- Live Webcam Box -->
                            <div class="relative w-full bg-slate-950 rounded-2xl overflow-hidden aspect-video flex items-center justify-center border border-slate-800">
                                <video x-ref="video" autoplay muted playsinline class="w-full h-full object-cover transform -scale-x-100" x-show="cameraActive"></video>
                                <div x-show="!cameraActive" class="text-center p-6 text-slate-400">
                                    <div class="text-4xl mb-2">📷</div>
                                    <p class="text-sm font-bold text-slate-300">Kamera Rekam Wajah Belum Aktif</p>
                                    <p class="text-xs text-slate-500 mt-1">Klik "Aktifkan Kamera" lalu hadapkan wajah ke kamera dengan cahaya cukup.</p>
                                </div>
                                <div x-show="cameraActive" class="absolute bottom-3 left-3 right-3 flex items-center justify-between px-3 py-1.5 rounded-xl bg-slate-900/75 backdrop-blur-xs text-[11px] text-white font-semibold">
                                    <span x-text="modelReady ? '🟢 Model AI Siap' : '⏳ Memuat Model AI Wajah...'"></span>
                                    <span x-text="'Sampel terkumpul: ' + capturedDescriptors.length + ' / 3'"></span>
                                </div>
                            </div>

                            <!-- Action Controls -->
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="button" @click="captureSample()" :disabled="!cameraActive || !modelReady || capturing || capturedDescriptors.length >= 3"
                                        class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 disabled:opacity-50 text-white font-black rounded-xl text-xs transition cursor-pointer shadow-xs">
                                    <span x-text="capturing ? 'Mendeteksi Wajah...' : '📸 Ambil Sampel Wajah (' + capturedDescriptors.length + '/3)'"></span>
                                </button>

                                <button type="button" @click="saveSamples()" :disabled="capturedDescriptors.length === 0 || saving"
                                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-black rounded-xl text-xs transition cursor-pointer shadow-xs">
                                    <span x-text="saving ? 'Menyimpan...' : '💾 Simpan Data Wajah'"></span>
                                </button>

                                <button type="button" x-show="capturedDescriptors.length > 0" @click="capturedDescriptors = []; feedback = ''"
                                        class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition cursor-pointer">
                                    🔄 Ulangi Sampel
                                </button>

                                <button type="button" x-show="selected.has_face" @click="deleteFaceData()" :disabled="saving"
                                        class="ml-auto px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-xl text-xs transition cursor-pointer">
                                    🗑️ Hapus Data Wajah
                                </button>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 space-y-1">
                                <p class="font-extrabold text-slate-800">Tips Akurasi Tinggi:</p>
                                <ul class="list-disc list-inside space-y-0.5">
                                    <li>Ambil <strong>2–3 sampel</strong>: sampel 1 hadap lurus, sampel 2 sedikit miring kiri, sampel 3 sedikit miring kanan.</li>
                                    <li>Pastikan hanya ada <strong>1 wajah</strong> di depan kamera dengan pencahayaan depan yang jelas (tidak silau dari belakang).</li>
                                </ul>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function faceEnrollmentApp(config) {
            return {
                students: config.students || [],
                teachers: config.teachers || [],
                activeTab: config.preselectType === 'teacher' ? 'teacher' : 'student',
                search: '',
                selected: null,
                cameraActive: false,
                modelReady: false,
                capturing: false,
                saving: false,
                stream: null,
                capturedDescriptors: [],
                feedback: '',
                feedbackType: 'info',

                init() {
                    if (config.preselectId) {
                        const pool = this.activeTab === 'teacher' ? this.teachers : this.students;
                        const found = pool.find(p => p.id === config.preselectId);
                        if (found) this.selected = found;
                    }
                    if (!this.selected && this.students.length > 0) {
                        this.selected = this.students[0];
                    }
                },

                get filteredList() {
                    const list = this.activeTab === 'teacher' ? this.teachers : this.students;
                    const q = this.search.trim().toLowerCase();
                    if (!q) return list;
                    return list.filter(p =>
                        p.nama.toLowerCase().includes(q) ||
                        p.identifier.toLowerCase().includes(q) ||
                        p.sublabel.toLowerCase().includes(q)
                    );
                },

                registeredCount(type) {
                    const list = type === 'teacher' ? this.teachers : this.students;
                    return list.filter(p => p.has_face).length;
                },

                selectPerson(person) {
                    this.selected = person;
                    this.capturedDescriptors = [];
                    this.feedback = '';
                },

                async toggleCamera() {
                    if (this.cameraActive) {
                        this.stopCamera();
                    } else {
                        await this.startCamera();
                    }
                },

                async startCamera() {
                    this.feedback = 'Mengaktifkan kamera & memuat model AI wajah lokal...';
                    this.feedbackType = 'info';
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                            audio: false
                        });
                        this.$refs.video.srcObject = this.stream;
                        this.cameraActive = true;

                        await window.HybridFace.loadModels('/models/face-api');
                        this.modelReady = true;
                        this.feedback = 'Kamera & Model AI siap! Arahkan wajah lalu klik "Ambil Sampel Wajah".';
                        this.feedbackType = 'success';
                    } catch (err) {
                        this.stopCamera();
                        this.feedback = 'Gagal mengaktifkan kamera / model AI: ' + (err.message || err);
                        this.feedbackType = 'error';
                    }
                },

                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(t => t.stop());
                        this.stream = null;
                    }
                    if (this.$refs.video) {
                        this.$refs.video.srcObject = null;
                    }
                    this.cameraActive = false;
                },

                async captureSample() {
                    if (!this.cameraActive || !this.modelReady || this.capturing) return;
                    this.capturing = true;
                    this.feedback = 'Mendeteksi wajah...';
                    this.feedbackType = 'info';
                    try {
                        const result = await window.HybridFace.detectSingleDescriptor(this.$refs.video);
                        if (!result) {
                            this.feedback = 'Wajah tidak terdeteksi jelas. Pastikan wajah menghadap kamera dengan cahaya cukup.';
                            this.feedbackType = 'error';
                            return;
                        }
                        this.capturedDescriptors.push(result.descriptor);
                        this.feedback = `Sampel ke-${this.capturedDescriptors.length} berhasil diambil! ${this.capturedDescriptors.length < 3 ? 'Ambil lagi dengan sedikit variasi pose atau langsung klik Simpan.' : 'Sudah 3 sampel maksimal, silakan klik Simpan Data Wajah.'}`;
                        this.feedbackType = 'success';
                    } catch (err) {
                        this.feedback = 'Gagal membaca wajah: ' + (err.message || err);
                        this.feedbackType = 'error';
                    } finally {
                        this.capturing = false;
                    }
                },

                async saveSamples() {
                    if (!this.selected || this.capturedDescriptors.length === 0 || this.saving) return;
                    this.saving = true;
                    try {
                        const res = await fetch(config.saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                type: this.selected.type,
                                id: this.selected.id,
                                descriptors: this.capturedDescriptors
                            })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            throw new Error(data.message || 'Gagal menyimpan data wajah.');
                        }
                        this.selected.has_face = true;
                        this.selected.sample_count = data.sample_count;
                        this.selected.registered_at = data.registered_at;
                        this.capturedDescriptors = [];
                        this.feedback = data.message;
                        this.feedbackType = 'success';
                    } catch (err) {
                        this.feedback = err.message || 'Terjadi kesalahan saat menyimpan.';
                        this.feedbackType = 'error';
                    } finally {
                        this.saving = false;
                    }
                },

                async deleteFaceData() {
                    if (!this.selected || !confirm(`Hapus data wajah tersimpan untuk ${this.selected.nama}?`)) return;
                    this.saving = true;
                    try {
                        const res = await fetch(config.deleteUrl, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                type: this.selected.type,
                                id: this.selected.id
                            })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            throw new Error(data.message || 'Gagal menghapus data wajah.');
                        }
                        this.selected.has_face = false;
                        this.selected.sample_count = 0;
                        this.selected.registered_at = null;
                        this.capturedDescriptors = [];
                        this.feedback = data.message;
                        this.feedbackType = 'success';
                    } catch (err) {
                        this.feedback = err.message || 'Gagal menghapus.';
                        this.feedbackType = 'error';
                    } finally {
                        this.saving = false;
                    }
                }
            };
        }
    </script>
</x-app-layout>
