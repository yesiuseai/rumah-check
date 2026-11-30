<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            if ($request->user()?->isTechnician()) {
                return redirect()->route('technician.dashboard')
                    ->withErrors(['role' => 'Akses dialihkan ke Ruang Kerja Teknisi Terverifikasi.']);
            }

            return redirect()->route('dashboard')
                ->withErrors(['role' => 'Halaman tersebut khusus untuk akun Teknisi Terverifikasi.']);
        }

        return $next($request);
    }
}