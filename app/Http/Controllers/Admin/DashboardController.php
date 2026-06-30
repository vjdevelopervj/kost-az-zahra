<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penyewa;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar     = Kamar::count();
        $kamarTerisi    = Kamar::status('terisi')->count();
        $persenOkupansi = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;

        $bookingPending = Booking::where('status_booking', 'pending')->count();

        $pendapatanBulanIni = Pembayaran::where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->whereYear('tanggal_pembayaran', now()->year)
            ->sum('jumlah_dibayar');

        $pendapatanBulanLalu = Pembayaran::where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_pembayaran', now()->subMonth()->month)
            ->whereYear('tanggal_pembayaran', now()->subMonth()->year)
            ->sum('jumlah_dibayar');

        $persenPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100)
            : 0;

        $totalPenyewa = Penyewa::aktif()->count();

        $lantaiList = Kamar::select('lantai')->distinct()->orderBy('lantai')->pluck('lantai');

        $statusLantai = $lantaiList->map(function ($lantai) {
            $total  = Kamar::lantai($lantai)->count();
            $terisi = Kamar::lantai($lantai)->status('terisi')->count();
            $persen = $total > 0 ? round(($terisi / $total) * 100) : 0;
            return [
                'lantai' => $lantai,
                'total'  => $total,
                'terisi' => $terisi,
                'persen' => $persen,
            ];
        });

        $aktivitasTerbaru = Booking::with(['penyewa', 'kamar', 'pembayaran'])
            ->orderByDesc('id_booking')
            ->limit(5)
            ->get();

        $days   = collect(range(29, 0))->map(fn($i) => now()->subDays($i)->toDateString());
        $labels = $days->map(fn($d) => Carbon::parse($d)->format('d M'));

        $bookingPerHari = Booking::select(
                DB::raw('DATE(tanggal_booking) as tgl'),
                DB::raw('COUNT(*) as total')
            )
            ->where('tanggal_booking', '>=', now()->subDays(29)->toDateString())
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $grafikBooking = $days->map(fn($d) => $bookingPerHari->get($d, 0))->values();

        $penyewaPerHari = Booking::select(
                DB::raw('DATE(tanggal_booking) as tgl'),
                DB::raw('COUNT(DISTINCT id_penyewa) as total')
            )
            ->where('tanggal_booking', '>=', now()->subDays(29)->toDateString())
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $grafikPenyewa = $days->map(fn($d) => $penyewaPerHari->get($d, 0))->values();

        $kamarTersisiCount = Kamar::status('terisi')->count();
        $kamarKosongCount  = Kamar::status('kosong')->count();

        $kamarAktifPerHari = Booking::select(
                DB::raw('DATE(tanggal_booking) as tgl'),
                DB::raw('COUNT(DISTINCT id_kamar) as total')
            )
            ->where('status_booking', 'approved')
            ->where('tanggal_booking', '>=', now()->subDays(29)->toDateString())
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $grafikKamar = $days->map(fn($d) => $kamarAktifPerHari->get($d, 0))->values();

        return view('components.admin-page.dashboard', compact(
            'totalKamar', 'kamarTerisi', 'persenOkupansi',
            'bookingPending', 'pendapatanBulanIni', 'persenPendapatan',
            'totalPenyewa', 'statusLantai', 'aktivitasTerbaru',
            'labels', 'grafikBooking', 'grafikPenyewa',
            'grafikKamar', 'kamarTersisiCount', 'kamarKosongCount',
        ));
    }

    // ── AJAX: Aktivitas Booking Terbaru ─────────────────────────────
    public function aktivitasTerbaru()
    {
        $bookings = Booking::with(['penyewa', 'kamar', 'pembayaran'])
            ->orderByDesc('id_booking')
            ->limit(5)
            ->get();

        $data = $bookings->map(function ($booking) {
            return [
                'nama'              => $booking->penyewa->nama ?? '-',
                'nomor_kamar'       => $booking->kamar->nomor_kamar ?? '-',
                'status_booking'    => $booking->status_booking,
                'jumlah_dibayar'    => $booking->pembayaran?->jumlah_dibayar ?? 0,
                'status_pembayaran' => $booking->pembayaran?->status_pembayaran ?? null,
                'tanggal_booking'   => $booking->tanggal_booking,
                'iso'               => \Carbon\Carbon::parse($booking->tanggal_booking)->toISOString(),
            ];
        });

        return response()->json($data);
    }
}