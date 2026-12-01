<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaceRecognitionController extends Controller
{
    /**
     * Display the Face Enrollment management page (Admin only).
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses pendaftaran wajah khusus Administrator.');
        }

        $students = Student::aktif()
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get()
            ->map(function (Student $s) {
                $samples = is_array($s->face_descriptor) ? $s->face_descriptor : [];
                $sampleCount = !empty($samples) ? (is_array($samples[0] ?? null) ? count($samples) : 1) : 0;

                return [
                    'type' => 'student',
                    'id' => $s->id,
                    'nama' => $s->nama,
                    'identifier' => $s->nisn ?? $s->nis ?? '-',
                    'sublabel' => $s->formatted_kelas,
                    'foto_url' => $s->foto_url,
                    'has_face' => $sampleCount > 0,
                    'sample_count' => $sampleCount,
                    'registered_at' => $s->face_registered_at ? $s->face_registered_at->format('d/m/Y H:i') : null,
                ];
            })
            ->values();

        $teachers = User::whereIn('role', ['guru', 'wali_kelas'])
            ->orderBy('name')
            ->get()
            ->map(function (User $t) {
                $samples = is_array($t->face_descriptor) ? $t->face_descriptor : [];
                $sampleCount = !empty($samples) ? (is_array($samples[0] ?? null) ? count($samples) : 1) : 0;

                return [
                    'type' => 'teacher',
                    'id' => $t->id,
                    'nama' => $t->name,
                    'identifier' => $t->qr_code_value . ' • ' . $t->email,
                    'sublabel' => $t->getFormattedWaliClass(),
                    'foto_url' => null,
                    'has_face' => $sampleCount > 0,
                    'sample_count' => $sampleCount,
                    'registered_at' => $t->face_registered_at ? $t->face_registered_at->format('d/m/Y H:i') : null,
                ];
            })
            ->values();

        $preselectType = $request->query('type', 'student');
        $preselectId = $request->query('id') ? (int) $request->query('id') : null;

        return view('face.enrollment', compact('students', 'teachers', 'preselectType', 'preselectId'));
    }

    /**
     * Save 1-5 face descriptor samples (128 floats each) for a student or teacher.
     */
    public function save(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(['student', 'teacher'])],
            'id' => ['required', 'integer'],
            'descriptors' => ['required', 'array', 'min:1', 'max:5'],
            'descriptors.*' => ['required', 'array', 'size:128'],
            'descriptors.*.*' => ['required', 'numeric'],
        ]);

        // Sanitize numeric floats
        $cleanDescriptors = array_map(
            fn (array $vec) => array_map(fn ($v) => round((float) $v, 6), $vec),
            $validated['descriptors']
        );

        if ($validated['type'] === 'student') {
            $person = Student::findOrFail($validated['id']);
            $person->update([
                'face_descriptor' => $cleanDescriptors,
                'face_registered_at' => now(),
            ]);
            $name = $person->nama;
        } else {
            $person = User::whereIn('role', ['guru', 'wali_kelas'])->findOrFail($validated['id']);
            $person->update([
                'face_descriptor' => $cleanDescriptors,
                'face_registered_at' => now(),
            ]);
            $name = $person->name;
        }

        return response()->json([
            'success' => true,
            'message' => "Data wajah {$name} berhasil disimpan (" . count($cleanDescriptors) . " sampel).",
            'sample_count' => count($cleanDescriptors),
            'registered_at' => now()->format('d/m/Y H:i'),
        ]);
    }

    /**
     * Remove saved face descriptor data for a student or teacher.
     */
    public function destroy(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(['student', 'teacher'])],
            'id' => ['required', 'integer'],
        ]);

        if ($validated['type'] === 'student') {
            $person = Student::findOrFail($validated['id']);
            $name = $person->nama;
        } else {
            $person = User::whereIn('role', ['guru', 'wali_kelas'])->findOrFail($validated['id']);
            $name = $person->name;
        }

        $person->update([
            'face_descriptor' => null,
            'face_registered_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Data wajah {$name} berhasil dihapus.",
        ]);
    }

    /**
     * Return all registered face descriptors for active students & teachers (Admin only, for 1:N Face-Only scan).
     */
    public function descriptors()
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $people = collect();

        $students = Student::aktif()
            ->whereNotNull('face_descriptor')
            ->get(['id', 'nisn', 'nama', 'kelas', 'face_descriptor']);

        foreach ($students as $s) {
            if (!$s->hasRegisteredFace()) {
                continue;
            }
            $code = $s->nisn;
            if (!$code) {
                continue;
            }
            $people->push([
                'type' => 'student',
                'id' => $s->id,
                'code' => (string) $code,
                'nama' => $s->nama,
                'kelas' => $s->formatted_kelas,
                'descriptors' => $s->face_descriptor,
            ]);
        }

        $teachers = User::whereIn('role', ['guru', 'wali_kelas'])
            ->whereNotNull('face_descriptor')
            ->get(['id', 'name', 'email', 'assigned_class', 'face_descriptor']);

        foreach ($teachers as $t) {
            if (!$t->hasRegisteredFace()) {
                continue;
            }
            $people->push([
                'type' => 'teacher',
                'id' => $t->id,
                'code' => $t->qr_code_value,
                'nama' => $t->name,
                'kelas' => $t->getAssignedClass() ?? 'Guru Pengajar',
                'descriptors' => $t->face_descriptor,
            ]);
        }

        return response()->json([
            'success' => true,
            'count' => $people->count(),
            'people' => $people->values(),
        ]);
    }
}
