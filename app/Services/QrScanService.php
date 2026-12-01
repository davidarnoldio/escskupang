<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\TeacherAttendance;
use App\Models\User;

class QrScanService
{
    public function __construct(
        protected AttendanceRuleService $rules
    ) {}

    /**
     * Resolve a raw QR / barcode payload into a Student or Teacher model.
     */
    public function resolveTarget(string $rawInput): array
    {
        $isTeacherScan = false;
        $teacherId = null;
        $teacherEmail = null;

        if (str_starts_with($rawInput, '{') && str_ends_with($rawInput, '}')) {
            $json = json_decode($rawInput, true);
            if (is_array($json)) {
                if (isset($json['type']) && in_array(strtolower($json['type']), ['teacher', 'guru'], true)) {
                    $isTeacherScan = true;
                    $teacherId = $json['id'] ?? null;
                    $teacherEmail = $json['email'] ?? null;
                } elseif (isset($json['teacher_id'])) {
                    $isTeacherScan = true;
                    $teacherId = $json['teacher_id'];
                } elseif (isset($json['nisn'])) {
                    $rawInput = trim((string) $json['nisn']);
                } elseif (isset($json['nis'])) {
                    $rawInput = trim((string) $json['nis']);
                }
            }
        }

        if (!$isTeacherScan) {
            if (preg_match('/^(guru|teacher)[-:\s]+(\d+)$/i', $rawInput, $matches)) {
                $isTeacherScan = true;
                $teacherId = (int) $matches[2];
            } elseif (preg_match('/^(guru|teacher)[-:\s]+(.+)$/i', $rawInput, $matches)) {
                $isTeacherScan = true;
                $teacherEmail = trim($matches[2]);
            }
        }

        if ($isTeacherScan) {
            $query = User::whereIn('role', ['guru', 'wali_kelas']);
            if ($teacherId) {
                $query->where('id', $teacherId);
            } elseif ($teacherEmail) {
                $query->where('email', $teacherEmail);
            } else {
                $query->where(function ($q) use ($rawInput) {
                    $q->where('email', $rawInput)->orWhere('id', $rawInput);
                });
            }

            $teacher = $query->first();
            if (!$teacher) {
                return ['found' => false, 'message' => "Data Guru dengan identitas QR '{$rawInput}' tidak ditemukan!"];
            }

            return ['found' => true, 'role_type' => 'teacher', 'model' => $teacher];
        }

        if (preg_match('/^(nisn|nis)[:\s]+(.*)$/i', $rawInput, $matches)) {
            $rawInput = trim($matches[2]);
        }

        $possibleTeacher = User::whereIn('role', ['guru', 'wali_kelas'])
            ->where('email', $rawInput)
            ->first();
        if ($possibleTeacher) {
            return ['found' => true, 'role_type' => 'teacher', 'model' => $possibleTeacher];
        }

        $student = Student::where('nisn', $rawInput)->first();
        if (!$student) {
            return ['found' => false, 'message' => "Data siswa atau guru dengan kode/identitas '{$rawInput}' tidak ditemukan!"];
        }

        if ($student->isAlumni()) {
            return ['found' => false, 'message' => "Siswa {$student->nama} telah berstatus LULUS (Alumni) dan tidak dapat melakukan presensi."];
        }

        return ['found' => true, 'role_type' => 'student', 'model' => $student];
    }

    /**
     * Build short face verification note tag & metadata.
     */
    public function buildFaceMeta(string $status = 'none', ?int $similarity = null): array
    {
        $tag = match ($status) {
            'verified' => '[Wajah Cocok' . ($similarity !== null ? " {$similarity}%" : '') . ']',
            'face_only' => '[Absen Wajah Tanpa QR' . ($similarity !== null ? " {$similarity}%" : '') . ']',
            'unregistered' => '[Belum Rekam Wajah]',
            'override' => '[Override Admin]',
            default => null,
        };

        return [
            'status' => $status,
            'similarity' => $similarity,
            'tag' => $tag,
            'warning' => $status === 'unregistered',
        ];
    }

    /**
     * Process 2-phase student attendance ('masuk' or 'pulang').
     */
    public function processStudentAttendance(Student $student, string $scanMode = 'masuk', array $faceMeta = []): array
    {
        $today = now()->format('Y-m-d');
        $time = now()->format('H:i:s');
        $currentTimeHM = now()->format('H:i');

        $thresholds = $this->rules->getStudentThresholds($student);
        $jamTerlambatConfig = $thresholds['jam_terlambat'];
        $jamPulangConfig = $thresholds['jam_pulang'];

        $attendance = Attendance::where('student_id', $student->id)
            ->where('tanggal', $today)
            ->first();

        $personData = [
            'id' => $student->id,
            'nama' => $student->nama,
            'nisn' => $student->nisn ?? $student->nis,
            'kelas' => $student->kelas,
            'foto_url' => $student->foto_url,
            'is_abk' => $student->is_abk,
        ];

        // Scan 3+: already checked in & checked out
        if ($attendance && !empty($attendance->jam_masuk) && !empty($attendance->jam_pulang)) {
            return [
                'success' => false,
                'already_completed' => true,
                'scan_type' => 'invalid',
                'title' => 'Presensi Tidak Valid (Batas Scan Habis)!',
                'role_type' => 'student',
                'message' => "Presensi TIDAK VALID! Siswa {$student->nama} ({$student->kelas}) SUDAH melakukan scan masuk jam [{$attendance->jam_masuk}] dan scan pulang jam [{$attendance->jam_pulang}]. Batas scan presensi hari ini maksimal 2 kali (1x Masuk & 1x Keluar). Silakan hadir kembali besok.",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $attendance->jam_masuk,
                    'jam_pulang' => $attendance->jam_pulang,
                    'status_text' => 'TIDAK VALID (Batas 2x Scan)',
                ],
            ];
        }

        // Mode Pulang
        if ($scanMode === 'pulang') {
            if (!$attendance || empty($attendance->jam_masuk)) {
                return [
                    'success' => false,
                    'not_checked_in' => true,
                    'scan_type' => 'not_checked_in',
                    'title' => 'Belum Absen Masuk!',
                    'role_type' => 'student',
                    'message' => "Siswa {$student->nama} ({$student->kelas}) belum tercatat ABSEN MASUK hari ini. Silakan pilih mode 'Scan Absen Masuk' terlebih dahulu.",
                    'person' => $personData,
                    'attendance' => [
                        'tanggal' => $today,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'status_text' => 'BELUM ABSEN MASUK',
                    ],
                ];
            }

            $isEarlyDeparture = $currentTimeHM < $jamPulangConfig;
            if ($isEarlyDeparture) {
                $earlyMinutes = $this->rules->diffMinutesFromTarget($today, $time, $jamPulangConfig);
                $statusText = "PULANG AWAL ({$earlyMinutes}m Lebih Awal)";
                $message = "Presensi PULANG Siswa Dicatat! {$student->nama} ({$student->kelas}) pulang DULUAN pada jam [{$time}] ({$earlyMinutes} menit sebelum jam pulang resmi {$jamPulangConfig} WITA). Jam Masuk: [{$attendance->jam_masuk}].";
                $keteranganPulang = "Pulang Awal (Duluan {$earlyMinutes} menit): [{$time}]";
            } else {
                $statusText = "PULANG TEPAT WAKTU (Jam {$time})";
                $message = "Presensi PULANG Berhasil! Siswa {$student->nama} ({$student->kelas}) dicatat PULANG TEPAT WAKTU pada jam [{$time}]. Jam Masuk: [{$attendance->jam_masuk}].";
                $keteranganPulang = "Pulang: [{$time}]";
            }

            if (!empty($faceMeta['tag'])) {
                $keteranganPulang .= ' ' . $faceMeta['tag'];
            }

            $attendance->update([
                'jam_pulang' => $time,
                'keterangan' => $attendance->keterangan ? $attendance->keterangan . ' | ' . $keteranganPulang : $keteranganPulang,
            ]);

            return [
                'success' => true,
                'scan_type' => 'pulang',
                'role_type' => 'student',
                'message' => $message,
                'face_status' => $faceMeta['status'] ?? 'none',
                'face_similarity' => $faceMeta['similarity'] ?? null,
                'face_warning' => $faceMeta['warning'] ?? false,
                'enroll_url' => route('face.enrollment', ['type' => 'student', 'id' => $student->id]),
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $attendance->jam_masuk,
                    'jam_pulang' => $time,
                    'is_late' => false,
                    'is_early' => $isEarlyDeparture,
                    'status_text' => $statusText,
                    'jam_pulang_target' => $jamPulangConfig,
                ],
            ];
        }

        // Mode Masuk: reject duplicate check-in
        if ($attendance && !empty($attendance->jam_masuk)) {
            return [
                'success' => false,
                'already_checked_in' => true,
                'scan_type' => 'already_checked_in',
                'title' => 'Sudah Absen Masuk!',
                'role_type' => 'student',
                'message' => "Siswa {$student->nama} ({$student->kelas}) sudah tercatat ABSEN MASUK hari ini pada jam [{$attendance->jam_masuk}]. Untuk mencatat kepulangan, silakan ubah mode ke 'Scan Absen Pulang'.",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $attendance->jam_masuk,
                    'jam_pulang' => null,
                    'status_text' => 'SUDAH ABSEN MASUK',
                ],
            ];
        }

        // Outside check-in hours
        if ($currentTimeHM >= $jamPulangConfig || $currentTimeHM < '05:30') {
            return [
                'success' => false,
                'outside_hours' => true,
                'scan_type' => 'outside_hours',
                'title' => 'Presensi Masuk Ditolak!',
                'role_type' => 'student',
                'message' => "Presensi MASUK Ditolak! Waktu presensi hari ini sudah berakhir (Batas akhir presensi masuk: {$jamPulangConfig} WITA). Siswa {$student->nama} ({$student->kelas}) dipersilakan hadir dan melakukan presensi kembali besok pagi.",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'waktu' => $time,
                    'status_text' => 'DITOLAK (Di Luar Jam Masuk)',
                    'jam_pulang_target' => $jamPulangConfig,
                ],
            ];
        }

        // Check-in (ABK exempt from late)
        $isLate = !$student->is_abk && ($currentTimeHM > $jamTerlambatConfig);
        $lateMinutes = $isLate ? $this->rules->diffMinutesFromTarget($today, $time, $jamTerlambatConfig) : 0;

        $abkLabel = $student->is_abk ? ' (ABK)' : '';
        $statusNote = $isLate
            ? "Masuk: [{$time}] - Terlambat {$lateMinutes} menit{$abkLabel}"
            : "Masuk: [{$time}] - " . ($student->is_abk ? 'Hadir (ABK)' : 'Tepat Waktu');
        if (!empty($faceMeta['tag'])) {
            $statusNote .= ' ' . $faceMeta['tag'];
        }

        $statusText = $isLate ? "TERLAMBAT ({$lateMinutes}m)" : ($student->is_abk ? 'HADIR (ABK)' : 'HADIR (Tepat Waktu)');
        $message = $isLate
            ? "Presensi MASUK Dicatat! Siswa {$student->nama} ({$student->kelas}) dicatat TERLAMBAT {$lateMinutes} menit pada jam [{$time}] (Batas Masuk: {$jamTerlambatConfig})."
            : "Presensi MASUK Berhasil! Siswa {$student->nama} ({$student->kelas}) dicatat HADIR" . ($student->is_abk ? ' (ABK)' : ' TEPAT WAKTU') . " pada jam [{$time}].";

        Attendance::updateOrCreate(
            ['student_id' => $student->id, 'tanggal' => $today],
            ['jam_masuk' => $time, 'status' => 'hadir', 'keterangan' => $statusNote]
        );

        return [
            'success' => true,
            'scan_type' => 'masuk',
            'role_type' => 'student',
            'message' => $message,
            'face_status' => $faceMeta['status'] ?? 'none',
            'face_similarity' => $faceMeta['similarity'] ?? null,
            'face_warning' => $faceMeta['warning'] ?? false,
            'enroll_url' => route('face.enrollment', ['type' => 'student', 'id' => $student->id]),
            'person' => $personData,
            'attendance' => [
                'tanggal' => $today,
                'jam_masuk' => $time,
                'jam_pulang' => null,
                'is_late' => $isLate,
                'late_minutes' => $lateMinutes,
                'status_text' => $statusText,
                'jam_terlambat' => $jamTerlambatConfig,
            ],
        ];
    }

    /**
     * Process 2-phase teacher attendance ('masuk' or 'pulang').
     */
    public function processTeacherAttendance(User $teacher, string $scanMode = 'masuk', array $faceMeta = []): array
    {
        $today = now()->format('Y-m-d');
        $time = now()->format('H:i:s');
        $currentTimeHM = now()->format('H:i');

        $thresholds = $this->rules->getTeacherThresholds();
        $jamTerlambatConfig = $thresholds['jam_terlambat'];
        $jamPulangConfig = $thresholds['jam_pulang'];

        $teacherAttendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->where('tanggal', $today)
            ->first();

        $personData = [
            'id' => $teacher->id,
            'nama' => $teacher->name,
            'email' => $teacher->email,
            'kelas' => $teacher->getAssignedClass() ?? 'Guru Pengajar',
            'is_guru' => true,
        ];

        // Scan 3+
        if ($teacherAttendance && !empty($teacherAttendance->jam_masuk) && !empty($teacherAttendance->jam_pulang)) {
            return [
                'success' => false,
                'already_completed' => true,
                'scan_type' => 'invalid',
                'title' => 'Presensi Tidak Valid (Batas Scan Habis)!',
                'role_type' => 'teacher',
                'message' => "Presensi TIDAK VALID! Guru {$teacher->name} SUDAH melakukan scan masuk jam [{$teacherAttendance->jam_masuk}] dan scan pulang jam [{$teacherAttendance->jam_pulang}]. Batas scan presensi hari ini maksimal 2 kali (1x Masuk & 1x Keluar).",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $teacherAttendance->jam_masuk,
                    'jam_pulang' => $teacherAttendance->jam_pulang,
                    'status_text' => 'TIDAK VALID (Batas 2x Scan)',
                ],
            ];
        }

        // Mode Pulang
        if ($scanMode === 'pulang') {
            if (!$teacherAttendance || empty($teacherAttendance->jam_masuk)) {
                return [
                    'success' => false,
                    'not_checked_in' => true,
                    'scan_type' => 'not_checked_in',
                    'title' => 'Belum Absen Masuk!',
                    'role_type' => 'teacher',
                    'message' => "Guru {$teacher->name} belum tercatat ABSEN MASUK hari ini. Silakan pilih mode 'Scan Absen Masuk' terlebih dahulu.",
                    'person' => $personData,
                    'attendance' => [
                        'tanggal' => $today,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'status_text' => 'BELUM ABSEN MASUK',
                    ],
                ];
            }

            $isEarlyDeparture = $currentTimeHM < $jamPulangConfig;
            if ($isEarlyDeparture) {
                $earlyMinutes = $this->rules->diffMinutesFromTarget($today, $time, $jamPulangConfig);
                $statusText = "PULANG AWAL ({$earlyMinutes}m Lebih Awal)";
                $message = "Presensi PULANG Guru Dicatat! {$teacher->name} pulang DULUAN pada jam [{$time}] ({$earlyMinutes} menit sebelum jam pulang resmi {$jamPulangConfig} WITA). Jam Masuk: [{$teacherAttendance->jam_masuk}].";
                $keteranganPulang = "Pulang Awal (Duluan {$earlyMinutes} menit): [{$time}]";
            } else {
                $statusText = "PULANG (Jam {$time})";
                $message = "Presensi PULANG Guru Berhasil! {$teacher->name} dicatat PULANG pada jam [{$time}]. Jam Masuk: [{$teacherAttendance->jam_masuk}].";
                $keteranganPulang = "Pulang: [{$time}]";
            }

            if (!empty($faceMeta['tag'])) {
                $keteranganPulang .= ' ' . $faceMeta['tag'];
            }

            $teacherAttendance->update([
                'jam_pulang' => $time,
                'keterangan' => $teacherAttendance->keterangan ? $teacherAttendance->keterangan . ' | ' . $keteranganPulang : $keteranganPulang,
            ]);

            return [
                'success' => true,
                'scan_type' => 'pulang',
                'role_type' => 'teacher',
                'message' => $message,
                'face_status' => $faceMeta['status'] ?? 'none',
                'face_similarity' => $faceMeta['similarity'] ?? null,
                'face_warning' => $faceMeta['warning'] ?? false,
                'enroll_url' => route('face.enrollment', ['type' => 'teacher', 'id' => $teacher->id]),
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $teacherAttendance->jam_masuk,
                    'jam_pulang' => $time,
                    'is_late' => false,
                    'is_early' => $isEarlyDeparture,
                    'status_text' => $statusText,
                    'jam_pulang_target' => $jamPulangConfig,
                ],
            ];
        }

        // Mode Masuk: reject duplicate check-in
        if ($teacherAttendance && !empty($teacherAttendance->jam_masuk)) {
            return [
                'success' => false,
                'already_checked_in' => true,
                'scan_type' => 'already_checked_in',
                'title' => 'Sudah Absen Masuk!',
                'role_type' => 'teacher',
                'message' => "Guru {$teacher->name} sudah tercatat ABSEN MASUK hari ini pada jam [{$teacherAttendance->jam_masuk}]. Untuk mencatat kepulangan, silakan ubah mode ke 'Scan Absen Pulang'.",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'jam_masuk' => $teacherAttendance->jam_masuk,
                    'jam_pulang' => null,
                    'status_text' => 'SUDAH ABSEN MASUK',
                ],
            ];
        }

        // Outside check-in hours
        if ($currentTimeHM >= $jamPulangConfig || $currentTimeHM < '05:30') {
            return [
                'success' => false,
                'outside_hours' => true,
                'scan_type' => 'outside_hours',
                'title' => 'Presensi Masuk Ditolak!',
                'role_type' => 'teacher',
                'message' => "Presensi MASUK Guru Ditolak! Waktu presensi hari ini sudah berakhir (Batas akhir presensi masuk: {$jamPulangConfig} WITA). Guru {$teacher->name} dipersilakan hadir dan melakukan presensi kembali besok pagi.",
                'person' => $personData,
                'attendance' => [
                    'tanggal' => $today,
                    'waktu' => $time,
                    'status_text' => 'DITOLAK (Di Luar Jam Masuk)',
                    'jam_pulang_target' => $jamPulangConfig,
                ],
            ];
        }

        // Check-in
        $isLate = $currentTimeHM > $jamTerlambatConfig;
        $lateMinutes = $isLate ? $this->rules->diffMinutesFromTarget($today, $time, $jamTerlambatConfig) : 0;

        $statusNote = $isLate
            ? "Masuk: [{$time}] - Terlambat {$lateMinutes} menit"
            : "Masuk: [{$time}] - Tepat Waktu";
        if (!empty($faceMeta['tag'])) {
            $statusNote .= ' ' . $faceMeta['tag'];
        }

        $statusText = $isLate ? "TERLAMBAT ({$lateMinutes}m)" : 'HADIR (Tepat Waktu)';
        $message = $isLate
            ? "Presensi MASUK Guru Dicatat! {$teacher->name} dicatat TERLAMBAT {$lateMinutes} menit pada jam [{$time}] (Batas: {$jamTerlambatConfig})."
            : "Presensi MASUK Guru Berhasil! {$teacher->name} dicatat HADIR TEPAT WAKTU pada jam [{$time}].";

        TeacherAttendance::updateOrCreate(
            ['teacher_id' => $teacher->id, 'tanggal' => $today],
            ['jam_masuk' => $time, 'status' => 'hadir', 'keterangan' => $statusNote]
        );

        return [
            'success' => true,
            'scan_type' => 'masuk',
            'role_type' => 'teacher',
            'message' => $message,
            'face_status' => $faceMeta['status'] ?? 'none',
            'face_similarity' => $faceMeta['similarity'] ?? null,
            'face_warning' => $faceMeta['warning'] ?? false,
            'enroll_url' => route('face.enrollment', ['type' => 'teacher', 'id' => $teacher->id]),
            'person' => $personData,
            'attendance' => [
                'tanggal' => $today,
                'jam_masuk' => $time,
                'jam_pulang' => null,
                'is_late' => $isLate,
                'late_minutes' => $lateMinutes,
                'status_text' => $statusText,
                'jam_terlambat' => $jamTerlambatConfig,
            ],
        ];
    }
}
