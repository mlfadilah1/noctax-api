<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRoleAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan kolom role bernilai 'admin'
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tolak akses
        return response()->json([
            'success' => false,
            'message' => 'Akses Ditolak! Fitur ini hanya untuk Admin.'
        ], 403);
    }
}