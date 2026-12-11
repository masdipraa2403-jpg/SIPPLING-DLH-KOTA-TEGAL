<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    //Handle an incoming request.
    public function handle(Request $request, Closure $next, ...$roles): Response 
    {
        //Pastikan user sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();

        //Pastikan akun aktif
        if ($user->status !== 'aktif') {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Akun Anda sedang nonaktif.',]);
        }

        //Cek role
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }
        return $next($request);
    }
}