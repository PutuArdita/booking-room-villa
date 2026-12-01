<?php

namespace App\Services;

use App\Mail\PaymentProofUploaded;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class AdminNotifier
{
    public function paymentProofUploaded(Booking $booking): void
    {
        $recipients = $this->recipients();

        if ($recipients === []) {
            return;
        }

        try {
            Mail::to($recipients)->locale('id')->send(new PaymentProofUploaded($booking));
        } catch (\Throwable $e) {
            report($e); // gagal kirim tidak boleh menggagalkan unggahan tamu
        }
    }

    private function recipients(): array
    {
        $configured = array_filter(array_map('trim', explode(',', (string) config('villa.notify_emails'))));

        if ($configured !== []) {
            return array_values(array_unique($configured));
        }

        return User::where('is_active', true)
            ->whereIn('role', ['admin', 'owner'])
            ->pluck('email')
            ->unique()
            ->values()
            ->all();
    }
}
