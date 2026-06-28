<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class PenghuniMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (!$user || !$user->isPenghuni()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak. Halaman ini hanya untuk Penghuni.'], 403);
            }
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Penghuni.');
        }

        return $next($request);
    }
}
