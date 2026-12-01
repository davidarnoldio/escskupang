<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

#[Fillable([
    'name', 'email', 'password', 'plain_password', 'role', 'is_active', 'student_id', 'assigned_class',
    'face_descriptor', 'face_registered_at',
    'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'nama_ibu_kandung',
    'alamat', 'rt', 'rw', 'dusun', 'desa_kelurahan', 'kecamatan', 'lintang', 'bujur', 'kode_pos',
    'status_kepegawaian', 'niy_nigk', 'nuptk', 'sk_pengangkatan', 'tmt_pengangkatan', 'lembaga_pengangkat',
    'sumber_gaji', 'keahlian_laboratorium', 'mampu_menangani_kebutuhan_khusus', 'no_hp', 'alasan_keluar_kerja',
    'jenis_sertifikasi', 'nomor_sertifikasi', 'tahun_sertifikasi', 'bidang_studi_sertifikasi', 'nrg', 'nomor_peserta'
])]
#[Hidden(['password', 'remember_token', 'plain_password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const STATUS_KEPEGAWAIAN_OPTIONS = [
        'PNS',
        'PPPK',
        'GTY/PTY',
        'Guru Honor Sekolah',
        'Tenaga Honor Sekolah',
        'Kontrak Kerja WNA',
    ];

    /**
     * Get the student record linked to parent user.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function homeworks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Homework::class, 'teacher_id');
    }

    public function teacherAttendances(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(TeacherAttendance::class, 'teacher_id');
    }

    public function studentDailyNotes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentDailyNote::class, 'teacher_id')->orderBy('tanggal', 'desc')->latest();
    }

    /**
     * Unique QR code string identifier for teacher scanning.
     */
    public function getQrCodeValueAttribute(): string
    {
        return 'GURU-' . $this->id;
    }

    /**
     * Role helper checks.
     */
    public function isParent(): bool
    {
        return $this->role === 'orang_tua';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'guru' || $this->role === 'wali_kelas';
    }

    /**
     * Get assigned class for homeroom teacher (returns null for admin).
     */
    public function getAssignedClass(): ?string
    {
        if ($this->isAdmin()) {
            return null;
        }

        if (!empty($this->assigned_class)) {
            return $this->assigned_class;
        }

        $classes = Student::OFFICIAL_CLASSES;
        usort($classes, fn($a, $b) => strlen($b) <=> strlen($a));
        $nameLower = strtolower($this->name);

        foreach ($classes as $class) {
            if (str_contains($nameLower, strtolower($class))) {
                return $class;
            }
        }

        return null;
    }

    /**
     * Get clean Wali Kelas label without duplicates (e.g. 'Wali Kelas 1', 'Guru Pengajar').
     */
    public function getFormattedWaliClass(): string
    {
        $assigned = $this->getAssignedClass();
        return $assigned ? Student::formatWaliClass($assigned) : 'Guru Pengajar';
    }

    /**
     * Check if user account is active.
     */
    public function isActive(): bool
    {
        return (bool) ($this->is_active ?? true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'face_descriptor' => 'array',
            'face_registered_at' => 'datetime',
        ];
    }

    public function hasRegisteredFace(): bool
    {
        return is_array($this->face_descriptor) && count($this->face_descriptor) > 0;
    }

    /**
     * Transparently encrypt/decrypt plain_password at rest (Option B).
     * Gracefully falls back if a legacy unencrypted value is encountered.
     */
    protected function plainPassword(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): ?string {
                if ($value === null || $value === '') {
                    return null;
                }
                try {
                    return Crypt::decryptString($value);
                } catch (DecryptException) {
                    return $value;
                }
            },
            set: function (?string $value): ?string {
                if ($value === null || $value === '') {
                    return null;
                }
                try {
                    Crypt::decryptString($value);
                    return $value;
                } catch (DecryptException) {
                    return Crypt::encryptString($value);
                }
            }
        );
    }
}
