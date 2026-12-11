<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('admin_logged_in') || session('admin_logged_in') !== true) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman Admin.');
        }

        return $next($request);
    }
}