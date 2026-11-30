<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureBookingAccess;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingLookupController extends Controller
{
    public function form(Request $request)
    {
        return view('booking.lookup', ['code' => strtoupper((string) $request->query('kode'))]);
    }

    public function check(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $booking = Booking::where('code', strtoupper(trim($data['code'])))
            ->whereRaw('LOWER(guest_email) = ?', [strtolower(trim($data['email']))])
            ->first();

        if (!$booking) {
            // Pesan sama untuk kode salah dan email salah
            return back()
                ->withInput($request->only('code'))
                ->withErrors(['code' => __('Kode booking atau email tidak cocok.')]);
        }

        EnsureBookingAccess::grant($booking->code);

        return redirect()->route('booking.show', $booking->code);
    }
}
