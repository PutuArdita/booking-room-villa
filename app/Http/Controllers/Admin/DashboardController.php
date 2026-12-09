<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function index(ReportService $reports)
    {
        $today = today()->toDateString();

        $stats = [
            'perlu_verifikasi' => Payment::where('status', Payment::PENDING)->count(),
            'menunggu_bayar' => Booking::where('status', Booking::PENDING)
                ->where('expires_at', '>', now())
                ->whereDoesntHave('payments', fn($q) => $q->where('status', Payment::PENDING))
                ->count(),
            'checkin_hari_ini' => Booking::where('status', Booking::CONFIRMED)
                ->whereDate('check_in', $today)->count(),
            'checkout_hari_ini' => Booking::where('status', Booking::CHECKED_IN)
                ->whereDate('check_out', $today)->count(),
            'menginap' => Booking::where('status', Booking::CHECKED_IN)->count(),
        ];

        $checkIns = Booking::with('rooms.roomType')
            ->where('status', Booking::CONFIRMED)
            ->whereDate('check_in', $today)
            ->get();

        $checkOuts = Booking::with('rooms.roomType')
            ->where('status', Booking::CHECKED_IN)
            ->whereDate('check_out', $today)
            ->get();

        $needsAction = Payment::with('booking.rooms.roomType')
            ->where('status', Payment::PENDING)
            ->oldest()
            ->take(5)
            ->get();

        $recent = Booking::with('rooms.roomType', 'payments')->latest('id')->take(8)->get();

        // Kinerja dan grafik: khusus owner
        $kpi = null;
        $chart = null;

        if (auth()->user()->role === 'owner') {
            $trend = $reports->trend(now(), 12);
            $current = $trend[count($trend) - 1];
            $previous = $trend[count($trend) - 2];

            $kpi = [
                'revenue' => $current['revenue'],
                'revenue_delta' => $this->percentDelta($current['revenue'], $previous['revenue']),
                'occupancy' => $current['occupancy'],
                'occupancy_delta' => $this->pointDelta($current['occupancy'], $previous['occupancy']),
                'bookings' => $current['bookings'],
                'bookings_delta' => $this->percentDelta($current['bookings'], $previous['bookings']),
            ];

            $chart = [
                'months' => array_column($trend, 'month'),
                'revenue' => array_column($trend, 'revenue'),
                'occupancy' => array_column($trend, 'occupancy'),
            ];
        }

        return view('admin.dashboard', compact('stats', 'checkIns', 'checkOuts', 'needsAction', 'recent', 'kpi', 'chart'));
    }

    private function percentDelta(float|int $current, float|int $previous): array
    {
        if ($previous == 0) {
            return $current == 0
                ? ['text' => 'Belum ada data', 'tone' => 'flat']
                : ['text' => 'Naik dari 0 bulan lalu', 'tone' => 'up'];
        }

        $pct = ($current - $previous) / $previous * 100;

        return [
            'text' => ($pct > 0 ? '+' : '') . number_format($pct, 1, ',', '.') . '% dari bulan lalu',
            'tone' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat'),
        ];
    }

    private function pointDelta(float|int $current, float|int $previous): array
    {
        $diff = round($current - $previous, 1);

        return [
            'text' => ($diff > 0 ? '+' : '') . number_format($diff, 1, ',', '.') . ' poin dari bulan lalu',
            'tone' => $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'flat'),
        ];
    }
}
