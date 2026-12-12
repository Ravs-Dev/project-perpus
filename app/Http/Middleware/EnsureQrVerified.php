<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureQrVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user()?->fresh();

        if ($user && $user->role === 'mahasiswa' && is_null($user->qr_verified_at)) {
            return redirect()->route('mahasiswa.qr.wait');
        }

        return $next($request);
    }
}