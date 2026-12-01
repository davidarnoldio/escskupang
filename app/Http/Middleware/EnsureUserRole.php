<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:admin') or ->middleware('role:admin,guru')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $allowed = false;
        foreach ($roles as $role) {
            $normalized = strtolower(trim($role));
            if ($normalized === 'admin' && $user->isAdmin()) {
                $allowed = true;
                break;
            }
            if (in_array($normalized, ['guru', 'wali_kelas', 'teacher'], true) && $user->isTeacher()) {
                $allowed = true;
                break;
            }
            if (in_array($normalized, ['orang_tua', 'parent'], true) && $user->isParent()) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk fitur ini.',
                ], 403);
            }
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
