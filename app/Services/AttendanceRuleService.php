<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Student;
use Carbon\Carbon;

class AttendanceRuleService
{
    public const TIMEZONE = 'Asia/Makassar';

    /**
     * Get configured operating hours for a student (ABK vs Regular).
     */
    public function getStudentThresholds(Student $student): array
    {
        if ($student->is_abk) {
            return [
                'jam_masuk' => Setting::get('jam_masuk_abk', '08:00'),
                'jam_terlambat' => Setting::get('jam_terlambat_abk', '08:30'),
                'jam_pulang' => Setting::get('jam_pulang_abk', '13:00'),
            ];
        }

        return [
            'jam_masuk' => Setting::get('jam_masuk', '07:00'),
            'jam_terlambat' => Setting::get('jam_terlambat', '07:30'),
            'jam_pulang' => Setting::get('jam_pulang', '14:00'),
        ];
    }

    /**
     * Get configured operating hours for teachers.
     */
    public function getTeacherThresholds(): array
    {
        $defaultTerlambat = Setting::get('jam_terlambat', '07:30');

        return [
            'jam_masuk' => Setting::get('jam_masuk_guru', Setting::get('jam_masuk', '07:00')),
            'jam_terlambat' => Setting::get('jam_terlambat_guru', $defaultTerlambat),
            'jam_pulang' => Setting::get('jam_pulang_guru', Setting::get('jam_pulang', '14:00')),
        ];
    }

    /**
     * Determine whether a student attendance record counts as late.
     * ABK students are always exempt from late classification.
     */
    public function isStudentLate(?Student $student, ?string $jamMasuk, ?string $keterangan = null, ?string $regularThreshold = null): bool
    {
        if (!$student || $student->is_abk) {
            return false;
        }

        $threshold = $regularThreshold ?? Setting::get('jam_terlambat', '07:30');

        return (!empty($jamMasuk) && substr($jamMasuk, 0, 5) > $threshold)
            || str_contains(strtolower($keterangan ?? ''), 'terlambat');
    }

    /**
     * Determine whether a teacher attendance record counts as late.
     */
    public function isTeacherLate(?string $jamMasuk, ?string $keterangan = null, ?string $threshold = null): bool
    {
        $limit = $threshold ?? Setting::get('jam_terlambat_guru', Setting::get('jam_terlambat', '07:30'));

        return (!empty($jamMasuk) && substr($jamMasuk, 0, 5) > $limit)
            || str_contains(strtolower($keterangan ?? ''), 'terlambat');
    }

    /**
     * Calculate absolute minute difference between an actual H:i:s time and a target H:i time.
     */
    public function diffMinutesFromTarget(string $tanggal, string $actualTime, string $targetHM): int
    {
        $actual = Carbon::parse($tanggal . ' ' . $actualTime, self::TIMEZONE);
        $target = Carbon::parse($tanggal . ' ' . $targetHM . ':00', self::TIMEZONE);

        return max(1, abs((int) $actual->diffInMinutes($target)));
    }
}
