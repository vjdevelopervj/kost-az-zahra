<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewa;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    // ─── GENERATE KODE BOOKING ────────────────────────────────────────
    private function generateKodeBooking(): string
    {
        do {
            $kode = 'BK-' . str_pad(random_int(10000, 99999), 5, '0', STR_PAD_LEFT);
        } while (Booking::where('kode_booking', $kode)->exists());

        return $kode;
    }

    // ─── KIRIM WA VIA FONNTE ─────────────────────────────────────────
    private function sendWhatsApp(string $nohp, string $message): bool
    {
        try {
            $token  = config('services.fonnte.token');
            $target = preg_replace('/^0/', '62', $nohp);

            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target'  => $target,
                'message' => $message,
            ]);

            $result = $response->json();

            if (!($result['status'] ?? false)) {
                Log::warning('Fonnte WA gagal terkirim', ['response' => $result, 'target' => $target]);
                return false;
            }

            Log::info('WA berhasil terkirim ke ' . $target);
            return true;

        } catch (\Exception $e) {
            Log::error('Fonnte exception: ' . $e->getMessage());
            return false;
        }
    }

    // ─── STORE PAYMENT ────────────────────────────────────────────────
    public function storePayment(Request $request)
    {
        try {
            $request->validate([
                'nama'     => 'required|string',
                'nohp'     => 'required|string',
                'alamat'   => 'required|string',
                'id_kamar' => 'required|integer|exists:kamar,id_kamar',
            ]);

            $kodeBooking = $this->generateKodeBooking();

            /** @var array{penyewa: Penyewa, kamar: \App\Models\Kamar, dp: float} $result */
            $result = DB::transaction(function () use ($request, $kodeBooking) {
                $penyewa = Penyewa::create([
                    'nama'           => $request->nama,
                    'no_hp'          => $request->nohp,
                    'alamat'         => $request->alamat,
                    'status_penyewa' => 'nonaktif',
                ]);

                $kamar = \App\Models\Kamar::findOrFail($request->id_kamar);
                $dp    = round($kamar->harga * 0.3);

                $booking = Booking::create([
                    'kode_booking'    => $kodeBooking,
                    'tanggal_booking' => Carbon::today()->toDateString(),
                    'tanggal_masuk'   => Carbon::today()->toDateString(),
                    'status_booking'  => 'pending',
                    'id_penyewa'      => $penyewa->id_penyewa,
                    'id_kamar'        => $kamar->id_kamar,
                    'id_admin'        => null,
                ]);

                Pembayaran::create([
                    'id_booking'         => $booking->id_booking,
                    'tanggal_pembayaran' => Carbon::today()->toDateString(),
                    'jumlah_dibayar'     => $dp,
                    'metode_pembayaran'  => 'QRIS',
                    'status_pembayaran'  => 'pending',
                ]);

                $kamar->update(['status_kamar' => 'Booking']);

                return compact('penyewa', 'kamar', 'dp');
            });

            $penyewa = $result['penyewa'];
            $kamar   = $result['kamar'];
            $dp      = $result['dp'];

            $hargaFormatted = 'Rp ' . number_format($kamar->harga, 0, ',', '.');
            $dpFormatted    = 'Rp ' . number_format($dp, 0, ',', '.');
            $statusUrl      = config('app.url') . '/#lihatstatus';

            $pesan = "✅ *Booking Kost Az-Zahra Berhasil!*\n\n"
                   . "Halo *{$penyewa->nama}*, terima kasih telah melakukan booking.\n\n"
                   . "📋 *Detail Booking:*\n"
                   . "• Kode Booking : *{$kodeBooking}*\n"
                   . "• Kamar        : Kamar {$kamar->nomor_kamar}\n"
                   . "• Harga/Bulan  : {$hargaFormatted}\n"
                   . "• DP Dibayar   : {$dpFormatted}\n"
                   . "• Status       : ⏳ Menunggu Verifikasi Admin\n\n"
                   . "🔍 *Cek Status Booking:*\n"
                   . "Gunakan kode *{$kodeBooking}* di halaman:\n"
                   . "{$statusUrl}\n\n"
                   . "_Admin akan memverifikasi pembayaran Anda dalam 1×24 jam._\n"
                   . "_Hubungi kami jika ada pertanyaan. 🙏_";

            $waSent = $this->sendWhatsApp($request->nohp, $pesan);

            return response()->json([
                'success'      => true,
                'kode_booking' => $kodeBooking,
                'wa_sent'      => $waSent,
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    // ─── CEK STATUS BOOKING ──────────────────────────────────────────
    public function checkStatus(Request $request)
    {
        $request->validate(['kode' => 'required|string']);

        $booking = Booking::with(['penyewa', 'kamar', 'pembayaran'])
            ->where('kode_booking', strtoupper(trim($request->kode)))
            ->first();

        if (!$booking) {
            return response()->json(['found' => false, 'message' => 'Kode booking tidak ditemukan.']);
        }

        $statusLabel = match ($booking->status_booking) {
            'pending'   => ['label' => 'Menunggu Verifikasi', 'color' => 'yellow'],
            'approved'  => ['label' => 'Lunas & Dikonfirmasi', 'color' => 'green'],
            'rejected'  => ['label' => 'Ditolak', 'color' => 'red'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'gray'],
            default     => ['label' => ucfirst($booking->status_booking), 'color' => 'gray'],
        };

        $canCancel = in_array($booking->status_booking, ['pending', 'approved']);

        return response()->json([
            'found'      => true,
            'can_cancel' => $canCancel,
            'booking'    => [
                'kode'               => $booking->kode_booking,
                'status'             => $booking->status_booking,
                'status_label'       => $statusLabel['label'],
                'status_color'       => $statusLabel['color'],
                'tanggal_booking'    => Carbon::parse($booking->tanggal_booking)->translatedFormat('d F Y'),
                'tanggal_masuk'      => Carbon::parse($booking->tanggal_masuk)->translatedFormat('d F Y'),
                'nama'               => $booking->penyewa?->nama ?? '-',
                'nohp'               => $booking->penyewa?->no_hp ?? '-',
                'nomor_kamar'        => $booking->kamar?->nomor_kamar ?? '-',
                'harga'              => 'Rp ' . number_format($booking->kamar?->harga ?? 0, 0, ',', '.'),
                'jumlah_dibayar'     => 'Rp ' . number_format($booking->pembayaran?->jumlah_dibayar ?? 0, 0, ',', '.'),
                'jumlah_dibayar_raw' => $booking->pembayaran?->jumlah_dibayar ?? 0,
                'metode_pembayaran'  => $booking->pembayaran?->metode_pembayaran ?? '-',
                'status_pembayaran'  => $booking->pembayaran?->status_pembayaran ?? '-',
            ],
        ]);
    }

    // ─── CANCEL BOOKING (oleh penyewa) ───────────────────────────────
    public function cancel(Request $request)
    {
        $request->validate([
            'kode'   => 'required|string',
            'alasan' => 'nullable|string|max:500',
        ]);

        $booking = Booking::with(['penyewa', 'kamar', 'pembayaran'])
            ->where('kode_booking', strtoupper(trim($request->kode)))
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Kode booking tidak ditemukan.'], 404);
        }

        if (!in_array($booking->status_booking, ['pending', 'approved'])) {
            return response()->json(['success' => false, 'message' => 'Booking ini tidak dapat dibatalkan.'], 422);
        }

        $statusSebelumnya = $booking->status_booking;

        DB::transaction(function () use ($booking) {
            $booking->update(['status_booking' => 'cancelled']);
            $booking->pembayaran?->update(['status_pembayaran' => 'refund_pending']);
            $booking->kamar?->update(['status_kamar' => 'Tersedia']);
            $booking->penyewa?->update(['status_penyewa' => 'nonaktif']);
        });

        $dpFormatted   = 'Rp ' . number_format($booking->pembayaran?->jumlah_dibayar ?? 0, 0, ',', '.');
        $adminWa       = config('services.fonnte.admin_wa');
        $adminWaFormat = preg_replace('/^62/', '0', $adminWa);
        $alasan        = $request->alasan ? "\n• Alasan       : {$request->alasan}" : '';

        // WA ke penyewa
        $pesanPenyewa = "🔴 *Pembatalan Booking Diterima*\n\n"
                      . "Halo *{$booking->penyewa?->nama}*,\n\n"
                      . "Permintaan pembatalan booking kamu telah kami terima.\n\n"
                      . "📋 *Detail Pembatalan:*\n"
                      . "• Kode Booking : *{$booking->kode_booking}*\n"
                      . "• Kamar        : Kamar {$booking->kamar?->nomor_kamar}\n"
                      . "• DP Dibayar   : {$dpFormatted}\n"
                      . "• Status       : 🔄 Menunggu Proses Refund{$alasan}\n\n"
                      . "💸 *Informasi Refund:*\n"
                      . "Admin akan menghubungi kamu untuk proses pengembalian dana.\n"
                      . "Harap siapkan nomor rekening / e-wallet untuk transfer.\n\n"
                      . "_Hubungi admin jika ada pertanyaan: {$adminWaFormat}_";

        $this->sendWhatsApp($booking->penyewa?->no_hp, $pesanPenyewa);

        // WA ke admin
        $pesanAdmin = "🔴 *Permintaan Pembatalan Booking!*\n\n"
                    . "Ada penyewa yang membatalkan booking dan meminta refund.\n\n"
                    . "📋 *Detail:*\n"
                    . "• Nama         : {$booking->penyewa?->nama}\n"
                    . "• No. HP       : {$booking->penyewa?->no_hp}\n"
                    . "• Kode Booking : *{$booking->kode_booking}*\n"
                    . "• Kamar        : Kamar {$booking->kamar?->nomor_kamar}\n"
                    . "• Status Asal  : " . strtoupper($statusSebelumnya) . "\n"
                    . "• DP Dibayar   : *{$dpFormatted}* (perlu direfund){$alasan}\n\n"
                    . "⚠️ Segera hubungi penyewa untuk proses pengembalian dana:\n"
                    . "👤 {$booking->penyewa?->nama} — {$booking->penyewa?->no_hp}";

        $this->sendWhatsApp($adminWa, $pesanAdmin);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibatalkan. Admin akan menghubungi kamu untuk proses refund.',
        ]);
    }

    // ─── APPROVE ──────────────────────────────────────────────────────
    public function approve(Request $request, $id)
    {
        $booking = Booking::with(['penyewa', 'kamar'])->findOrFail($id);
        $booking->update(['status_booking' => 'approved']);
        $booking->pembayaran?->update(['status_pembayaran' => 'lunas']);
        $booking->kamar?->update(['status_kamar' => 'Terisi']);
        $booking->penyewa?->update(['status_penyewa' => 'aktif']);

        if ($booking->penyewa?->no_hp) {
            $pesan = "✅ *Pembayaran Anda Telah Dikonfirmasi!*\n\n"
                   . "Halo *{$booking->penyewa->nama}*,\n\n"
                   . "Booking dengan kode *{$booking->kode_booking}* untuk *Kamar {$booking->kamar?->nomor_kamar}* "
                   . "sudah *LUNAS & DIKONFIRMASI* oleh admin.\n\n"
                   . "📅 Tanggal Masuk: " . Carbon::parse($booking->tanggal_masuk)->translatedFormat('d F Y') . "\n\n"
                   . "_Selamat datang di Kost Az-Zahra! Tunjukkan KTP Anda saat kedatangan. 🏠_";
            $this->sendWhatsApp($booking->penyewa->no_hp, $pesan);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Booking disetujui.']);
        }

        return back()->with('success', 'Booking disetujui.');
    }

    // ─── REJECT ───────────────────────────────────────────────────────
    public function reject(Request $request, $id)
    {
        $booking = Booking::with(['penyewa', 'kamar'])->findOrFail($id);
        $booking->update(['status_booking' => 'rejected']);
        $booking->pembayaran?->update(['status_pembayaran' => 'gagal']);
        $booking->kamar?->update(['status_kamar' => 'Tersedia']);

        if ($booking->penyewa?->no_hp) {
            $pesan = "❌ *Booking Tidak Dapat Diproses*\n\n"
                   . "Halo *{$booking->penyewa->nama}*,\n\n"
                   . "Maaf, booking dengan kode *{$booking->kode_booking}* untuk *Kamar {$booking->kamar?->nomor_kamar}* "
                   . "tidak dapat kami proses.\n\n"
                   . "_Silakan hubungi admin untuk informasi lebih lanjut atau lakukan booking ulang._";
            $this->sendWhatsApp($booking->penyewa->no_hp, $pesan);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Booking ditolak.']);
        }

        return back()->with('success', 'Booking ditolak.');
    }
}
