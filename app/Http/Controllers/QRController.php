<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Setting;
use App\Models\Student;
use App\Models\TeacherAttendance;
use App\Models\User;
use App\Services\QrScanService;
use Illuminate\Http\Request;

class QRController extends Controller
{
    public function __construct(
        protected QrScanService $qrScanService
    ) {}

    /**
     * Display the QR Code & Hybrid Face Attendance Scanner page.
     */
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses scanner presensi QR khusus Administrator.');
        }

        $today = now()->format('Y-m-d');
        $jamTerlambatReguler = Setting::get('jam_terlambat', '07:30');
        $jamTerlambatGuru = Setting::get('jam_terlambat_guru', $jamTerlambatReguler);

        $todayAttendances = Attendance::with('student')
            ->where('tanggal', $today)
            ->whereHas('student', fn ($q) => $q->aktif())
            ->latest('updated_at')
            ->get();

        $todayTeacherAttendances = TeacherAttendance::with('teacher')
            ->where('tanggal', $today)
            ->whereHas('teacher')
            ->latest('updated_at')
            ->get();

        return view('qr.scan', compact(
            'todayAttendances',
            'todayTeacherAttendances',
            'today',
            'jamTerlambatReguler',
            'jamTerlambatGuru'
        ));
    }

    /**
     * Lookup student or teacher by QR/barcode code for Hybrid 1:1 Face Verification.
     */
    public function lookup(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'found' => false,
                'message' => 'Akses scanner presensi QR khusus Administrator.',
            ], 403);
        }

        $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ]);

        $rawInput = trim($request->input('code', ''));
        $resolved = $this->qrScanService->resolveTarget($rawInput);

        if (!$resolved['found']) {
            return response()->json([
                'found' => false,
                'message' => $resolved['message'],
            ], 200);
        }

        if ($resolved['role_type'] === 'teacher') {
            /** @var User $teacher */
            $teacher = $resolved['model'];
            $hasFace = $teacher->hasRegisteredFace();

            return response()->json([
                'found' => true,
                'role_type' => 'teacher',
                'code' => $rawInput,
                'person' => [
                    'id' => $teacher->id,
                    'nama' => $teacher->name,
                    'identifier' => $teacher->qr_code_value . ' • ' . $teacher->email,
                    'kelas' => $teacher->getAssignedClass() ?? 'Guru Pengajar',
                    'foto_url' => null,
                    'is_abk' => false,
                ],
                'has_face' => $hasFace,
                'face_descriptors' => $hasFace ? $teacher->face_descriptor : [],
                'enroll_url' => route('face.enrollment', ['type' => 'teacher', 'id' => $teacher->id]),
            ]);
        }

        /** @var Student $student */
        $student = $resolved['model'];
        $hasFace = $student->hasRegisteredFace();

        return response()->json([
            'found' => true,
            'role_type' => 'student',
            'code' => $rawInput,
            'person' => [
                'id' => $student->id,
                'nama' => $student->nama,
                'identifier' => $student->nisn ?? $student->nis ?? '-',
                'kelas' => $student->kelas,
                'foto_url' => $student->foto_url,
                'is_abk' => (bool) $student->is_abk,
            ],
            'has_face' => $hasFace,
            'face_descriptors' => $hasFace ? $student->face_descriptor : [],
            'enroll_url' => route('face.enrollment', ['type' => 'student', 'id' => $student->id]),
        ]);
    }

    /**
     * Process scanned QR Code or Face-Only Attendance (Student or Teacher).
     */
    public function process(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses scanner presensi QR khusus Administrator.',
            ], 403);
        }

        if ($request->isMethod('get') && !$request->expectsJson() && !$request->ajax()) {
            return redirect()->route('qr.scan');
        }

        $request->validate([
            'nis' => ['nullable', 'string', 'max:100'],
            'nisn' => ['nullable', 'string', 'max:100'],
            'code' => ['nullable', 'string', 'max:100'],
            'mode' => ['nullable', 'string', 'in:masuk,pulang'],
            'face_status' => ['nullable', 'string', 'in:verified,face_only,unregistered,override,none'],
            'face_similarity' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $scanMode = $request->input('mode', 'masuk');
        $faceMeta = $this->qrScanService->buildFaceMeta(
            $request->input('face_status', 'none'),
            $request->filled('face_similarity') ? (int) $request->input('face_similarity') : null
        );
        $rawInput = trim($request->input('code') ?? $request->input('nisn') ?? $request->input('nis') ?? '');

        if (empty($rawInput)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode QR kosong atau tidak terbaca.',
            ], 200);
        }

        $resolved = $this->qrScanService->resolveTarget($rawInput);
        if (!$resolved['found']) {
            return response()->json([
                'success' => false,
                'message' => $resolved['message'],
            ], 200);
        }

        $result = $resolved['role_type'] === 'teacher'
            ? $this->qrScanService->processTeacherAttendance($resolved['model'], $scanMode, $faceMeta)
            : $this->qrScanService->processStudentAttendance($resolved['model'], $scanMode, $faceMeta);

        return response()->json($result, 200);
    }

    /**
     * Display printable Student QR ID Card.
     */
    public function card(Student $student)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        $isAuthorized = $user->isAdmin()
            || ($user->isParent() && $user->student_id === $student->id)
            || ($user->isTeacher() && (!$user->getAssignedClass() || strtolower($user->getAssignedClass()) === strtolower($student->kelas)));

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki wewenang untuk mencetak kartu QR siswa ini.');
        }

        return view('qr.card', compact('student'));
    }

    /**
     * Display printable Teacher QR ID Card.
     */
    public function teacherCard(User $teacher)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user) {
            abort(403);
        }

        if (!$teacher->isTeacher()) {
            abort(404, 'User ini bukan akun Guru.');
        }

        $isAuthorized = $user->isAdmin() || $user->id === $teacher->id;
        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengakses kartu QR Guru ini.');
        }

        return view('qr.teacher-card', compact('teacher'));
    }
}
