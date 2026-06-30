<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Penyewa;

class AdminPageController extends Controller
{
    public function dashboard()
    {
        return view('components.admin-page.dashboard');
    }

    public function kelolakamar()
    {
        return view('components.admin-page.kelola-kamar');
    }

    public function kelolabooking(Request $request)
    {
        $query = Booking::with(['penyewa', 'kamar', 'pembayaran'])
            ->orderBy('id_booking', 'desc');

        if ($request->filled('status')) {
            $query->where('status_booking', $request->status);
        }

        $bookings      = $query->get();
        $pendingCount  = Booking::where('status_booking', 'pending')->count();
        $approvedCount = Booking::where('status_booking', 'approved')
                            ->whereMonth('tanggal_booking', now()->month)->count();
        $rejectedCount = Booking::where('status_booking', 'rejected')->count();
        $cancelledCount= Booking::where('status_booking', 'cancelled')->count();

        // AJAX → return JSON
        if ($request->ajax()) {
            return response()->json([
                'bookings' => $bookings->map(fn($b) => [
                    'id_booking'      => $b->id_booking,
                    'kode_booking'    => $b->kode_booking,
                    'status_booking'  => $b->status_booking,
                    'tanggal_booking' => \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y'),
                    'tanggal_masuk'   => $b->tanggal_masuk,
                    'nama'            => $b->penyewa?->nama ?? '-',
                    'no_hp'           => $b->penyewa?->no_hp ?? '-',
                    'nomor_kamar'     => $b->kamar?->nomor_kamar ?? '-',
                    'jumlah_dibayar'  => number_format($b->pembayaran?->jumlah_dibayar ?? 0, 0, ',', '.'),
                    'metode'          => $b->pembayaran?->metode_pembayaran ?? '-',
                ]),
                'stats' => [
                    'pending'   => $pendingCount,
                    'approved'  => $approvedCount,
                    'rejected'  => $rejectedCount,
                    'cancelled' => $cancelledCount,
                ],
            ]);
        }

        return view('components.admin-page.kelola-booking', compact(
            'bookings', 'pendingCount', 'approvedCount', 'rejectedCount', 'cancelledCount'
        ));
    }

    public function kelolapenyewa(Request $request)
    {
        $query = Penyewa::with(['bookings.kamar'])->orderBy('id_penyewa', 'desc');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%')
                  ->orWhereHas('bookings.kamar', function ($q2) use ($request) {
                      $q2->where('nomor_kamar', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $penyewas       = $query->get();
        $totalPenyewa   = Penyewa::count();
        $totalAktif     = Penyewa::aktif()->count();
        $totalNonaktif  = Penyewa::nonaktif()->count();
        $pendingPenyewa = Booking::where('status_booking', 'pending')->count();

        if ($request->ajax()) {
            return response()->json([
                'penyewas' => $penyewas->map(fn($p) => [
                    'id_penyewa'     => $p->id_penyewa,
                    'nama'           => $p->nama,
                    'no_hp'          => $p->no_hp,
                    'alamat'         => $p->alamat,
                    'status_penyewa' => $p->status_penyewa,
                    'nomor_kamar'    => $p->bookings->first()?->kamar?->nomor_kamar,
                    'status_booking' => $p->bookings->first()?->status_booking,
                    'tanggal_masuk'  => $p->bookings->first()?->tanggal_masuk,
                ]),
                'stats' => [
                    'total'    => $totalPenyewa,
                    'aktif'    => $totalAktif,
                    'nonaktif' => $totalNonaktif,
                    'pending'  => $pendingPenyewa,
                ],
            ]);
        }

        return view('components.admin-page.kelola-penyewa', compact(
            'penyewas', 'totalPenyewa', 'totalAktif', 'totalNonaktif', 'pendingPenyewa'
        ));
    }

    public function kelolastatuskamar()
    {
        return view('components.admin-page.kelola-status-kamar');
    }

    public function updateStatusPenyewa(Request $request, $id)
    {
        $request->validate([
            'status_penyewa' => 'required|in:aktif,nonaktif',
        ]);

        $penyewa = Penyewa::findOrFail($id);
        $penyewa->status_penyewa = $request->status_penyewa;
        $penyewa->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status penyewa ' . $penyewa->nama . ' berhasil diperbarui.',
                'stats'   => [
                    'total'    => Penyewa::count(),
                    'aktif'    => Penyewa::aktif()->count(),
                    'nonaktif' => Penyewa::nonaktif()->count(),
                    'pending'  => Booking::where('status_booking', 'pending')->count(),
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Status penyewa ' . $penyewa->nama . ' berhasil diperbarui menjadi ' . ucfirst($request->status_penyewa) . '!');
    }
}
