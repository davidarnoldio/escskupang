                <!-- Result Card & Today's Scan Stream -->
                <div class="space-y-6">
                    <!-- Scan Result Feedback Alert -->
                    <div x-show="lastResult" x-transition class="bg-white p-6 rounded-3xl shadow-md border"
                         :class="!lastResult?.success ? 'border-rose-300 bg-rose-50/70' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'border-orange-300 bg-orange-50/70' : (lastResult?.scan_type === 'pulang' ? 'border-indigo-200 bg-indigo-50/40' : (lastResult?.attendance?.is_late ? 'border-amber-300 bg-amber-50/80' : 'border-emerald-200 bg-emerald-50/50')))">
                        
                        <div class="flex items-start gap-3 mb-3">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-lg font-black shrink-0 shadow-sm"
                                 :class="!lastResult?.success ? 'bg-rose-600 text-white' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'bg-orange-500 text-white' : (lastResult?.scan_type === 'pulang' ? 'bg-indigo-600 text-white' : (lastResult?.attendance?.is_late ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white')))">
                                <span x-text="!lastResult?.success ? '✕' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? '🏃' : (lastResult?.scan_type === 'pulang' ? '🏠' : (lastResult?.attendance?.is_late ? '⚠️' : '✓')))"></span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <template x-if="lastResult?.role_type">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider"
                                              :class="lastResult?.role_type === 'teacher' ? 'bg-purple-100 text-purple-900 border border-purple-200' : 'bg-slate-100 text-slate-800 border border-slate-200'"
                                              x-text="lastResult?.role_type === 'teacher' ? '👨‍🏫 Guru' : '🎒 Siswa'"></span>
                                    </template>

                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider"
                                          :class="!lastResult?.success ? 'bg-rose-100 text-rose-900 border border-rose-300 font-extrabold' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'bg-orange-100 text-orange-900 border border-orange-300 font-extrabold' : (lastResult?.scan_type === 'pulang' ? 'bg-indigo-100 text-indigo-900 border border-indigo-200' : (lastResult?.attendance?.is_late ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-emerald-100 text-emerald-900 border border-emerald-200')))"
                                          x-text="!lastResult?.success ? (lastResult?.already_checked_in ? 'SUDAH ABSEN MASUK' : (lastResult?.not_checked_in ? 'BELUM ABSEN MASUK' : (lastResult?.already_completed ? 'TIDAK VALID (>2x SCAN)' : (lastResult?.outside_hours ? 'DI LUAR JAM' : 'DITOLAK')))) : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? '⚠️ PULANG AWAL' : (lastResult?.scan_type === 'pulang' ? 'SCAN 2: PULANG' : 'SCAN 1: MASUK'))"></span>
                                </div>

                                <h4 class="font-extrabold text-sm mt-1"
                                    :class="!lastResult?.success ? 'text-rose-900 font-black' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'text-orange-950' : (lastResult?.scan_type === 'pulang' ? 'text-indigo-950' : (lastResult?.attendance?.is_late ? 'text-amber-950' : 'text-emerald-950')))"
                                    x-text="lastResult?.title || (!lastResult?.success ? 'Presensi Ditolak!' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'Presensi PULANG AWAL Dicatat!' : (lastResult?.scan_type === 'pulang' ? 'Presensi PULANG Berhasil!' : (lastResult?.attendance?.is_late ? 'Presensi MASUK (TERLAMBAT)!' : 'Presensi MASUK (Tepat Waktu)!'))))"></h4>
                                
                                <p class="text-xs mt-0.5 font-semibold leading-relaxed"
                                   :class="!lastResult?.success ? 'text-rose-800' : (lastResult?.scan_type === 'pulang' && lastResult?.attendance?.is_early ? 'text-orange-900' : (lastResult?.scan_type === 'pulang' ? 'text-indigo-900' : (lastResult?.attendance?.is_late ? 'text-amber-900' : 'text-emerald-900')))"
                                   x-text="lastResult?.message"></p>

                                <!-- Hybrid Face Verification Badge / Warning -->
                                <template x-if="lastResult?.success && lastResult?.face_status && lastResult?.face_status !== 'none'">
                                    <div class="mt-2 p-2.5 rounded-xl border text-[11px] font-bold flex items-center justify-between gap-2"
                                         :class="lastResult.face_status === 'verified' ? 'bg-emerald-100/80 border-emerald-300 text-emerald-900' : (lastResult.face_status === 'face_only' ? 'bg-indigo-100/80 border-indigo-300 text-indigo-950' : (lastResult.face_status === 'override' ? 'bg-amber-100/80 border-amber-300 text-amber-950' : 'bg-amber-50 border-amber-300 text-amber-900'))">
                                        <span x-text="lastResult.face_status === 'verified' ? ('✅ Wajah Terverifikasi (' + (lastResult.face_similarity ?? '-') + '%)') : (lastResult.face_status === 'face_only' ? ('👤 Absen Wajah Tanpa QR (' + (lastResult.face_similarity ?? '-') + '%)') : (lastResult.face_status === 'override' ? '⚡ Diterima via Override Admin' : '⚠️ Belum Rekam Wajah — Presensi QR tetap diterima'))"></span>
                                        <template x-if="lastResult.face_warning && lastResult.enroll_url">
                                            <a :href="lastResult.enroll_url" class="px-2 py-0.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-black shrink-0 transition">
                                                Rekam Wajah →
                                            </a>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Person Card Detail -->
                        <template x-if="lastResult?.person">
                            <div class="mt-4 p-4 bg-white/90 rounded-2xl border border-slate-100 shadow-2xs space-y-2">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-xs text-slate-400 font-medium">Nama</span>
                                    <span class="font-extrabold text-xs sm:text-sm text-slate-900" x-text="lastResult.person.nama"></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-xs text-slate-400 font-medium" x-text="lastResult.role_type === 'teacher' ? 'Email / Akun' : 'NISN'"></span>
                                    <span class="font-mono text-xs font-bold text-slate-700" x-text="lastResult.person.nisn || lastResult.person.email"></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-xs text-slate-400 font-medium">Kelas / Peran</span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold px-2 py-0.5 bg-slate-900 text-white rounded-md" x-text="lastResult.person.kelas"></span>
                                        <template x-if="lastResult.person.is_abk">
                                            <span class="text-[9px] font-black px-1.5 py-0.5 bg-amber-100 text-amber-900 border border-amber-300 rounded">ABK</span>
                                        </template>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-xs text-slate-400 font-medium">Jam Masuk (WITA)</span>
                                    <span class="font-mono text-xs font-extrabold text-slate-800" x-text="lastResult.attendance?.jam_masuk || '-'"></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-xs text-slate-400 font-medium">Jam Pulang (WITA)</span>
                                    <span class="font-mono text-xs font-extrabold" :class="lastResult.attendance?.jam_pulang ? 'text-indigo-600' : 'text-slate-400'" x-text="lastResult.attendance?.jam_pulang || 'Belum Scan Pulang'"></span>
                                </div>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-xs text-slate-400 font-medium">Status</span>
                                    <span class="text-xs font-black px-2.5 py-0.5 rounded-md"
                                          :class="!lastResult?.success ? 'bg-rose-100 text-rose-900 border border-rose-300' : (lastResult?.scan_type === 'pulang' ? 'bg-indigo-100 text-indigo-900 border border-indigo-200' : (lastResult?.attendance?.is_late ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300'))"
                                          x-text="lastResult?.attendance?.status_text || (!lastResult?.success ? 'DITOLAK' : 'HADIR')"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Scan History Log (Students & Teachers) -->
                    <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-200/80">
                        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                            <h3 class="font-extrabold text-xs text-slate-900 uppercase tracking-wider">Aktivitas Hari Ini ({{ \Carbon\Carbon::parse($today)->locale('id')->isoFormat('D MMMM YYYY') }})</h3>
                        </div>
                        
                        <!-- Tabs for student vs teacher stream -->
                        <div x-data="{ activeTab: 'students' }">
                            <div class="flex gap-2 mb-3">
                                <button @click="activeTab = 'students'" type="button" class="flex-1 py-1.5 px-3 rounded-xl text-xs font-bold transition"
                                        :class="activeTab === 'students' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                    🎒 Siswa (<span id="today-activity-count-students">{{ count($todayAttendances) }}</span>)
                                </button>
                                <button @click="activeTab = 'teachers'" type="button" class="flex-1 py-1.5 px-3 rounded-xl text-xs font-bold transition"
                                        :class="activeTab === 'teachers' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                    👨‍🏫 Guru (<span id="today-activity-count-teachers">{{ count($todayTeacherAttendances) }}</span>)
                                </button>
                            </div>

                            <!-- Student List -->
                            <div id="today-activity-list-students" x-show="activeTab === 'students'" class="divide-y divide-slate-100 max-h-[350px] overflow-y-auto space-y-1">
                                @forelse($todayAttendances as $att)
                                    @php
                                        $isLateHistory = $att->status === 'hadir' && $att->student && !$att->student->is_abk && (
                                            (!empty($att->jam_masuk) && substr($att->jam_masuk, 0, 5) > ($jamTerlambatReguler ?? '07:30'))
                                            || str_contains(strtolower($att->keterangan ?? ''), 'terlambat')
                                        );
                                        $isEarlyOutHistory = str_contains(strtolower($att->keterangan ?? ''), 'pulang awal');
                                    @endphp
                                    <div class="py-2.5 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2.5">
                                            @if($att->student && $att->student->foto_url)
                                                <img src="{{ $att->student->foto_url }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px] flex items-center justify-center border border-slate-200 shrink-0">
                                                    {{ strtoupper(substr($att->student->nama ?? 'S', 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-extrabold text-slate-900 flex items-center gap-1.5">
                                                    <span>{{ $att->student->nama ?? '-' }}</span>
                                                    @if($att->student && $att->student->is_abk)
                                                        <span class="px-1.5 py-0.2 text-[9px] font-black rounded bg-amber-100 text-amber-900 border border-amber-300">ABK</span>
                                                    @endif
                                                </p>
                                                <p class="text-[10px] text-slate-400 font-medium">{{ $att->student->kelas ?? '-' }} &bull; In: {{ $att->jam_masuk ?? '-' }} | Out: {{ $att->jam_pulang ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            @if($att->status === 'izin')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-sky-50 text-sky-800 border border-sky-200">
                                                    📝 IZIN
                                                </span>
                                            @elseif($att->status === 'sakit')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-purple-50 text-purple-800 border border-purple-200">
                                                    🏥 SAKIT
                                                </span>
                                            @elseif($att->status === 'alpa')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-rose-50 text-rose-800 border border-rose-200">
                                                    ❌ ALPA
                                                </span>
                                            @elseif($att->jam_pulang && $isEarlyOutHistory)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-orange-100 text-orange-900 border border-orange-300">
                                                    ⚠️ PULANG AWAL
                                                </span>
                                            @elseif($att->jam_pulang)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-indigo-50 text-indigo-800 border border-indigo-200">
                                                    🏠 PULANG
                                                </span>
                                            @elseif($isLateHistory)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                                    ⚠️ TERLAMBAT
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                    ✓ MASUK
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 py-6 text-center font-medium">Belum ada aktivitas presensi siswa hari ini.</p>
                                @endforelse
                            </div>

                            <!-- Teacher List -->
                            <div id="today-activity-list-teachers" x-show="activeTab === 'teachers'" class="divide-y divide-slate-100 max-h-[350px] overflow-y-auto space-y-1">
                                @forelse($todayTeacherAttendances as $tAtt)
                                    @php
                                        $isTeacherLate = $tAtt->status === 'hadir' && (
                                            (!empty($tAtt->jam_masuk) && substr($tAtt->jam_masuk, 0, 5) > ($jamTerlambatGuru ?? '07:30'))
                                            || str_contains(strtolower($tAtt->keterangan ?? ''), 'terlambat')
                                        );
                                        $isTeacherEarlyOut = str_contains(strtolower($tAtt->keterangan ?? ''), 'pulang awal');
                                    @endphp
                                    <div class="py-2.5 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-slate-900 text-amber-400 font-black text-[10px] flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($tAtt->teacher->name ?? 'G', 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900">{{ $tAtt->teacher->name ?? '-' }}</p>
                                                <p class="text-[10px] text-slate-400 font-medium">In: {{ $tAtt->jam_masuk ?? '-' }} | Out: {{ $tAtt->jam_pulang ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            @if($tAtt->status === 'izin')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-sky-50 text-sky-800 border border-sky-200">
                                                    📝 IZIN
                                                </span>
                                            @elseif($tAtt->status === 'sakit')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-purple-50 text-purple-800 border border-purple-200">
                                                    🏥 SAKIT
                                                </span>
                                            @elseif($tAtt->status === 'alpa')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-rose-50 text-rose-800 border border-rose-200">
                                                    ❌ ALPA
                                                </span>
                                            @elseif($tAtt->jam_pulang && $isTeacherEarlyOut)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-orange-100 text-orange-900 border border-orange-300">
                                                    ⚠️ PULANG AWAL
                                                </span>
                                            @elseif($tAtt->jam_pulang)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-indigo-50 text-indigo-800 border border-indigo-200">
                                                    🏠 PULANG
                                                </span>
                                            @elseif($isTeacherLate)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                                    ⚠️ TERLAMBAT
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                    ✓ MASUK
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 py-6 text-center font-medium">Belum ada aktivitas presensi guru hari ini.</p>
                                @endforelse
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
