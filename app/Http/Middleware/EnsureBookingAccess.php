<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBookingAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $code = (string) $request->route('code');

        if (in_array($code, (array) $request->session()->get('booking_access', []), true)) {
            return $next($request);
        }

        // Tautan bertanda tangan dari email memberi akses tanpa mengetik email lagi
        if ($request->isMethod('GET') && $request->hasValidSignature()) {
            self::grant($code);

            return $next($request);
        }

        return redirect()->route('booking.lookup', ['kode' => $code])
            ->with('error', __('Masukkan email untuk melihat booking Anda.'));
    }

    public static function grant(string $code): void
    {
        $granted = array_unique([...(array) session('booking_access', []), $code]);
        session(['booking_access' => $granted]);
    }
}
