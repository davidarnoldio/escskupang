    <script>
        function qrScannerApp() {
            return {
                inputSource: 'hardware',
                scannerFocused: true,
                autoFocusLock: true,
                hybridFaceEnabled: true,
                faceCameraActive: false,
                faceModelReady: false,
                faceStream: null,
                pendingFace: null,
                faceCheckState: 'idle',
                faceCheckMessage: '',
                lastFaceSimilarity: null,
                faceCheckAborted: false,
                faceOnlyActive: false,
                faceOnlyStream: null,
                faceOnlyStatusText: 'Menunggu kamera aktif...',
                registeredFaces: [],
                registeredFacesLoaded: false,
                faceOnlyCooldowns: {},
                faceOnlyStreakCode: '',
                faceOnlyStreakCount: 0,
                cameraActive: false,
                manualNis: '',
                scanMode: 'masuk',
                loading: false,
                lastResult: null,
                lastScannedCode: '',
                lastScannedAt: 0,
                html5QrCode: null,
                audioCtx: null,

                focusScannerInput() {
                    if (this.inputSource !== 'hardware') return;
                    this.$nextTick(() => {
                        if (this.$refs.scannerInput) {
                            this.$refs.scannerInput.focus();
                            this.scannerFocused = true;
                        }
                    });
                },

                onToggleHybrid() {
                    if (!this.hybridFaceEnabled) {
                        this.cancelPendingFace();
                        this.stopFaceCamera();
                    }
                    this.focusScannerInput();
                },

                async toggleFaceCamera() {
                    if (this.faceCameraActive) {
                        this.stopFaceCamera();
                    } else {
                        await this.startFaceCamera();
                    }
                    this.focusScannerInput();
                },

                async startFaceCamera() {
                    if (this.faceCameraActive && this.faceModelReady) return true;
                    try {
                        if (!this.faceCameraActive) {
                            this.faceStream = await navigator.mediaDevices.getUserMedia({
                                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                                audio: false
                            });
                            this.faceCameraActive = true;
                            await this.$nextTick();
                            if (this.$refs.faceVideo) {
                                this.$refs.faceVideo.srcObject = this.faceStream;
                                try {
                                    await this.$refs.faceVideo.play();
                                } catch (e) {}
                            }
                        }
                        if (!this.faceModelReady) {
                            await window.HybridFace.loadModels('/models/face-api');
                            this.faceModelReady = true;
                        }
                        return true;
                    } catch (err) {
                        this.stopFaceCamera();
                        this.faceCheckState = 'failed';
                        this.faceCheckMessage = 'Gagal mengakses kamera/model AI wajah: ' + (err.message || err);
                        return false;
                    }
                },

                stopFaceCamera() {
                    if (this.faceStream) {
                        this.faceStream.getTracks().forEach(t => t.stop());
                        this.faceStream = null;
                    }
                    if (this.$refs.faceVideo) {
                        this.$refs.faceVideo.srcObject = null;
                    }
                    this.faceCameraActive = false;
                },

                setInputSource(source) {
                    this.inputSource = source;
                    this.lastScannedCode = '';
                    this.lastScannedAt = 0;

                    if (source !== 'camera' && this.cameraActive) {
                        this.stopCamera();
                    }
                    if (source !== 'hardware') {
                        this.cancelPendingFace(false);
                        this.stopFaceCamera();
                    }
                    if (source !== 'face_only' && this.faceOnlyActive) {
                        this.stopFaceOnlyCamera();
                    }

                    if (source === 'hardware') {
                        this.focusScannerInput();
                    } else if (source === 'face_only') {
                        this.loadRegisteredFaces(false);
                    }
                },

                setScanMode(mode) {
                    this.scanMode = mode;
                    this.lastScannedCode = '';
                    this.lastScannedAt = 0;
                    this.faceOnlyCooldowns = {};
                    this.faceOnlyStreakCode = '';
                    this.faceOnlyStreakCount = 0;
                    this.cancelPendingFace();
                    this.focusScannerInput();
                },

                async loadRegisteredFaces(force = false) {
                    if (this.registeredFacesLoaded && !force) return;
                    this.faceOnlyStatusText = '⏳ Memuat data wajah terdaftar...';
                    try {
                        const res = await fetch("{{ route('face.descriptors', [], false) }}", {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success || !Array.isArray(data.people)) {
                            throw new Error(data.message || ('HTTP ' + res.status));
                        }
                        this.registeredFaces = data.people;
                        this.registeredFacesLoaded = true;
                        this.faceOnlyStatusText = this.registeredFaces.length > 0
                            ? `🟢 Siap mendeteksi wajah (${this.registeredFaces.length} orang terdaftar)`
                            : '⚠️ Belum ada wajah terdaftar. Silakan rekam wajah di menu Daftar Wajah.';
                    } catch (e) {
                        this.faceOnlyStatusText = '❌ Gagal memuat data wajah: ' + (e.message || 'Server error');
                    }
                },

                async toggleFaceOnlyCamera() {
                    if (this.faceOnlyActive) {
                        this.stopFaceOnlyCamera();
                    } else {
                        await this.startFaceOnlyCamera();
                    }
                },

                async startFaceOnlyCamera() {
                    this.faceOnlyStatusText = '⏳ Mengaktifkan kamera & model AI wajah...';
                    try {
                        await this.loadRegisteredFaces(false);
                        this.faceOnlyStream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                            audio: false
                        });
                        this.faceOnlyActive = true;
                        await this.$nextTick();
                        if (this.$refs.faceOnlyVideo) {
                            this.$refs.faceOnlyVideo.srcObject = this.faceOnlyStream;
                            try {
                                await this.$refs.faceOnlyVideo.play();
                            } catch (e) {}
                        }

                        if (!this.faceModelReady) {
                            await window.HybridFace.loadModels('/models/face-api');
                            this.faceModelReady = true;
                        }

                        if (this.registeredFaces.length === 0) {
                            this.faceOnlyStatusText = '⚠️ Belum ada wajah terdaftar. Klik "🧬 Daftar Wajah" di kanan atas.';
                        } else {
                            this.faceOnlyStatusText = `🟢 Kamera aktif — hadapkan wajah untuk ${this.scanMode === 'pulang' ? 'Absen Pulang' : 'Absen Masuk'}`;
                        }

                        this.runFaceOnlyLoop();
                    } catch (err) {
                        this.stopFaceOnlyCamera();
                        this.faceOnlyStatusText = '❌ Gagal mengaktifkan kamera wajah: ' + (err.message || err);
                    }
                },

                stopFaceOnlyCamera() {
                    this.faceOnlyActive = false;
                    this.faceOnlyStreakCode = '';
                    this.faceOnlyStreakCount = 0;
                    if (this.faceOnlyStream) {
                        this.faceOnlyStream.getTracks().forEach(t => t.stop());
                        this.faceOnlyStream = null;
                    }
                    if (this.$refs.faceOnlyVideo) {
                        this.$refs.faceOnlyVideo.srcObject = null;
                    }
                },

                async scanFaceOnlyOnce(ignoreCooldown = true) {
                    if (this.loading || !this.faceModelReady || !this.$refs.faceOnlyVideo) return;
                    if (this.registeredFaces.length === 0) {
                        this.faceOnlyStatusText = '⚠️ Belum ada wajah terdaftar.';
                        return;
                    }
                    try {
                        const detected = await window.HybridFace.detectSingleDescriptor(this.$refs.faceOnlyVideo);
                        if (!detected || !detected.descriptor) {
                            this.faceOnlyStatusText = `🟢 Wajah belum terdeteksi — hadapkan wajah ke kamera (${this.scanMode === 'pulang' ? 'Absen Pulang' : 'Absen Masuk'})`;
                            return;
                        }
                        const match = window.HybridFace.findBestMatch(detected.descriptor, this.registeredFaces, 0.56);
                        if (match.matched && match.person) {
                            const code = match.person.code;
                            const now = Date.now();
                            const lastAt = this.faceOnlyCooldowns[code] || 0;

                            if (!ignoreCooldown && (now - lastAt) < 5000) {
                                this.faceOnlyStatusText = `✓ ${match.person.nama} baru saja diproses — silakan orang berikutnya`;
                                return;
                            }

                            this.faceOnlyCooldowns[code] = now;
                            this.faceOnlyStatusText = `⏳ Mengenali ${match.person.nama} (${match.similarity}%) — mencatat ${this.scanMode === 'pulang' ? 'Pulang' : 'Masuk'}...`;
                            await this.submitAttendance(code, 'face_only', match.similarity);
                            if (this.faceOnlyActive) {
                                this.faceOnlyStatusText = `✓ Selesai (${match.person.nama}) — hadapkan wajah berikutnya`;
                            }
                        } else {
                            this.faceOnlyStatusText = match.person
                                ? `🔎 Belum cocok (${match.person.nama}: ${match.similarity}%) — dekatkan wajah atau perbaiki cahaya`
                                : '🔎 Wajah tidak dikenali — pastikan wajah sudah terdaftar';
                        }
                    } catch (e) {
                        console.error('Face-only scan error:', e);
                        this.faceOnlyStatusText = '❌ Error deteksi wajah: ' + (e.message || e);
                    }
                },

                async runFaceOnlyLoop() {
                    while (this.faceOnlyActive && this.inputSource === 'face_only') {
                        await this.scanFaceOnlyOnce(false);
                        await new Promise(resolve => setTimeout(resolve, 450));
                    }
                },

                init() {
                    try {
                        this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    } catch (e) {}

                    this.focusScannerInput();

                    // Keep hardware barcode input ready when user triggers scan from Taffware / Android Barcode-to-PC
                    document.addEventListener('keydown', (e) => {
                        if (this.inputSource !== 'hardware' || !this.autoFocusLock) return;
                        if (e.ctrlKey || e.metaKey || e.altKey) return;
                        if (!e.key || e.key.length !== 1) return;
                        const active = document.activeElement;
                        const isEditable = active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active.tagName === 'SELECT' || active.isContentEditable);
                        if (!isEditable && this.$refs.scannerInput) {
                            this.$refs.scannerInput.focus();
                            this.scannerFocused = true;
                        }
                    });
                },

                playBeep(success = true) {
                    try {
                        if (!this.audioCtx) {
                            this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                        }
                        const osc = this.audioCtx.createOscillator();
                        const gain = this.audioCtx.createGain();
                        osc.type = success ? 'sine' : 'sawtooth';
                        osc.frequency.value = success ? 880 : 330;
                        gain.gain.setValueAtTime(0.15, this.audioCtx.currentTime);
                        osc.connect(gain);
                        gain.connect(this.audioCtx.destination);
                        osc.start();
                        osc.stop(this.audioCtx.currentTime + (success ? 0.15 : 0.3));
                    } catch (e) {}
                },

                toggleCamera() {
                    if (this.cameraActive) {
                        this.stopCamera();
                    } else {
                        this.startCamera();
                    }
                },

                startCamera() {
                    this.html5QrCode = new Html5Qrcode("reader");
                    const config = { fps: 10, qrbox: { width: 250, height: 250 } };

                    this.html5QrCode.start(
                        { facingMode: "environment" },
                        config,
                        (decodedText) => {
                            const trimmed = decodedText.trim();
                            const now = Date.now();
                            // Prevent rapid duplicate camera reads for the same QR code within 5 seconds
                            if (this.loading || (trimmed === this.lastScannedCode && (now - this.lastScannedAt) < 5000)) {
                                return;
                            }
                            this.lastScannedCode = trimmed;
                            this.lastScannedAt = now;
                            this.processNis(trimmed);
                        },
                        (errorMessage) => {}
                    ).then(() => {
                        this.cameraActive = true;
                    }).catch(err => {
                        alert("Gagal mengaktifkan kamera: " + err);
                    });
                },

                stopCamera() {
                    if (this.html5QrCode) {
                        this.html5QrCode.stop().then(() => {
                            this.cameraActive = false;
                        }).catch(() => {
                            this.cameraActive = false;
                        });
                    }
                },

                submitManualNis() {
                    const trimmed = this.manualNis.trim();
                    this.manualNis = '';
                    if (!trimmed) {
                        this.focusScannerInput();
                        return;
                    }
                    const now = Date.now();
                    // Cooldown 5 seconds for duplicate hardware / barcode-to-PC scan bursts
                    if (this.loading || (trimmed === this.lastScannedCode && (now - this.lastScannedAt) < 5000)) {
                        this.focusScannerInput();
                        return;
                    }
                    this.lastScannedCode = trimmed;
                    this.lastScannedAt = now;
                    this.processNis(trimmed);
                },

                async processNis(code) {
                    if (this.loading) return;

                    if (this.inputSource === 'hardware' && this.hybridFaceEnabled) {
                        await this.lookupAndVerifyHybrid(code);
                        return;
                    }

                    await this.submitAttendance(code, 'none', null);
                },

                async lookupAndVerifyHybrid(code) {
                    this.loading = true;
                    this.cancelPendingFace(false);
                    try {
                        const response = await fetch("{{ route('qr.lookup', [], false) }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json"
                            },
                            body: JSON.stringify({ code: code })
                        });
                        const lookup = await response.json();

                        if (!lookup.found) {
                            this.lastResult = {
                                success: false,
                                message: lookup.message || 'Data tidak ditemukan.'
                            };
                            this.playBeep(false);
                            this.loading = false;
                            this.focusScannerInput();
                            return;
                        }

                        // Case 1: Person has not registered face yet -> allow QR attendance with warning
                        if (!lookup.has_face) {
                            this.loading = false;
                            await this.submitAttendance(code, 'unregistered', null);
                            return;
                        }

                        // Case 2: Person has registered face -> run 1:1 Face Verification
                        this.pendingFace = lookup;
                        this.loading = false;
                        await this.runPendingFaceCheck();
                    } catch (error) {
                        this.lastResult = {
                            success: false,
                            message: "Gagal memeriksa data QR untuk verifikasi wajah."
                        };
                        this.playBeep(false);
                        this.loading = false;
                        this.focusScannerInput();
                    }
                },

                async runPendingFaceCheck() {
                    if (!this.pendingFace) return;
                    this.faceCheckAborted = false;
                    this.faceCheckState = 'checking';
                    this.lastFaceSimilarity = null;
                    this.faceCheckMessage = `Arahkan wajah ${this.pendingFace.person.nama} ke kamera...`;

                    const ready = await this.startFaceCamera();
                    if (!ready || this.faceCheckAborted || !this.pendingFace) {
                        this.playBeep(false);
                        return;
                    }

                    let bestSimilarity = 0;
                    const maxAttempts = 18; // ~4.5 seconds

                    for (let attempt = 0; attempt < maxAttempts; attempt++) {
                        if (this.faceCheckAborted || !this.pendingFace) return;

                        try {
                            const detected = await window.HybridFace.detectSingleDescriptor(this.$refs.faceVideo);
                            if (detected && detected.descriptor) {
                                const match = window.HybridFace.matchAgainstSaved(
                                    detected.descriptor,
                                    this.pendingFace.face_descriptors,
                                    0.58
                                );
                                if (match.similarity > bestSimilarity) {
                                    bestSimilarity = match.similarity;
                                }
                                this.lastFaceSimilarity = bestSimilarity;
                                this.faceCheckMessage = `Mencocokkan wajah ${this.pendingFace.person.nama}... (${match.similarity}%)`;

                                if (match.matched) {
                                    const verifiedCode = this.pendingFace.code;
                                    this.pendingFace = null;
                                    this.faceCheckState = 'idle';
                                    await this.submitAttendance(verifiedCode, 'verified', match.similarity);
                                    return;
                                }
                            } else {
                                this.faceCheckMessage = `Wajah belum terdeteksi jelas — hadapkan wajah ${this.pendingFace.person.nama} ke kamera...`;
                            }
                        } catch (e) {}

                        await new Promise(resolve => setTimeout(resolve, 250));
                    }

                    if (this.faceCheckAborted || !this.pendingFace) return;

                    this.faceCheckState = 'failed';
                    this.lastFaceSimilarity = bestSimilarity;
                    this.faceCheckMessage = bestSimilarity > 0
                        ? `Wajah tidak cocok dengan ${this.pendingFace.person.nama} (Kemiripan tertinggi: ${bestSimilarity}%). Coba lagi atau gunakan Override Admin.`
                        : `Wajah tidak terdeteksi di kamera. Pastikan pencahayaan cukup, lalu coba lagi atau gunakan Override Admin.`;
                    this.playBeep(false);
                },

                async overrideAdminAttendance() {
                    if (!this.pendingFace) return;
                    const code = this.pendingFace.code;
                    const sim = this.lastFaceSimilarity;
                    this.pendingFace = null;
                    this.faceCheckState = 'idle';
                    await this.submitAttendance(code, 'override', sim);
                },

                cancelPendingFace(refocus = true) {
                    this.faceCheckAborted = true;
                    this.pendingFace = null;
                    this.faceCheckState = 'idle';
                    this.faceCheckMessage = '';
                    this.lastFaceSimilarity = null;
                    if (refocus) {
                        this.lastScannedCode = '';
                        this.lastScannedAt = 0;
                        this.focusScannerInput();
                    }
                },

                async submitAttendance(code, faceStatus = 'none', faceSimilarity = null) {
                    if (this.loading) return;
                    this.loading = true;

                    try {
                        const response = await fetch("{{ route('qr.process', [], false) }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json"
                            },
                            body: JSON.stringify({
                                code: code,
                                nis: code,
                                mode: this.scanMode,
                                face_status: faceStatus,
                                face_similarity: faceSimilarity
                            })
                        });

                        let data;
                        try {
                            data = await response.json();
                        } catch (jsonErr) {
                            const errText = await response.text();
                            data = {
                                success: false,
                                message: "Respon server (" + response.status + "): " + (errText.replace(/<[^>]*>?/gm, '').trim().substring(0, 150) || "Gagal memproses respon server.")
                            };
                        }
                        this.lastResult = data;
                        this.playBeep(data.success);
                        if (data.success) {
                            this.refreshTodayActivity();
                        }
                    } catch (error) {
                        this.lastResult = {
                            success: false,
                            message: "Gagal terhubung ke server presensi. Pastikan koneksi internet stabil."
                        };
                        this.playBeep(false);
                    } finally {
                        this.loading = false;
                        this.focusScannerInput();
                    }
                },

                async refreshTodayActivity() {
                    try {
                        const res = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                        if (!res.ok) return;
                        const html = await res.text();
                        const doc = new DOMParser().parseFromString(html, 'text/html');
                        const ids = [
                            'today-activity-count-students',
                            'today-activity-count-teachers',
                            'today-activity-list-students',
                            'today-activity-list-teachers',
                        ];
                        for (const id of ids) {
                            const fresh = doc.getElementById(id);
                            const current = document.getElementById(id);
                            if (fresh && current) {
                                current.innerHTML = fresh.innerHTML;
                            }
                        }
                    } catch (e) {}
                }
            }
        }
    </script>
