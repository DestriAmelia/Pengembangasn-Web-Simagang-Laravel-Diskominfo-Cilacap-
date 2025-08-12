<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        
        // Check if user has any of the required roles
        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // If user doesn't have required role, redirect based on their actual role
        switch ($user->role) {
            case 'siswa':
                return redirect()->route('siswa.dashboard')->with('error', 'Akses ditolak.');
            case 'mentor':
                return redirect()->route('mentor.dashboard')->with('error', 'Akses ditolak.');
            default:
                return redirect()->route('dashboard')->with('error', 'Akses ditolak.');
        }
    }
}