<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Cek apakah admin sudah login via Auth guard 'admin' dan berstatus approved.
     * Jika belum → redirect ke halaman login admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthorized: Silakan login terlebih dahulu.'], 401);
            }

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::guard('admin')->user();
        if ($user->role !== 'admin' || $user->status !== 'approved') {
            Auth::guard('admin')->logout();
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Akses ditolak: Akun Anda tidak memiliki hak akses admin.'], 403);
            }

            return redirect()
                ->route('admin.login')
                ->with('error', 'Akses ditolak: Akun Anda tidak memiliki hak akses admin.');
        }

        return $next($request);
    }
}
