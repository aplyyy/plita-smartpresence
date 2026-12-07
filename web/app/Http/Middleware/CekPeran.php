<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $peran)
    {
        $akun = $request->user();
        abort_unless($akun && $akun->status === 'aktif' && $akun->peran === $peran, 403);

        return $next($request);
    }
}
