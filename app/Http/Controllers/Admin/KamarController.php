<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    // ── Helper: bangun query dengan filter ────────
    private function buildQuery(Request $request)
    {
        $query = Kamar::query();

        if ($request->filled('search')) {
            $query->where('nomor_kamar', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('lantai')) {
            $query->where('lantai', $request->lantai);
        }
        if ($request->filled('status')) {
            $query->where('status_kamar', $request->status);
        }

        return $query->orderBy('lantai')->orderBy('urutan')->orderBy('nomor_kamar');
    }

    // ── Kelola Kamar (master data) ────────────────
    public function index(Request $request)
    {
        $kamars        = $this->buildQuery($request)->get();
        $totalKamar    = Kamar::count();
        $kamarTerisi   = Kamar::where('status_kamar', 'Terisi')->count();
        $kamarTersedia = Kamar::where('status_kamar', 'Tersedia')->count();

        // AJAX → return JSON
        if ($request->ajax()) {
            return response()->json([
                'kamars'        => $kamars->map(fn($k) => [
                    'id_kamar'    => $k->id_kamar,
                    'nomor_kamar' => $k->nomor_kamar,
                    'lantai'      => $k->lantai,
                    'harga'       => $k->harga,
                    'harga_fmt'   => number_format($k->harga, 0, ',', '.'),
                    'status_kamar'=> $k->status_kamar,
                    'gambar'      => $k->gambar ? asset('storage/' . $k->gambar) : null,
                    'spesifikasi' => $k->spesifikasi,
                    'fasilitas'   => $k->fasilitas,
                ]),
                'stats' => [
                    'total'    => $totalKamar,
                    'terisi'   => $kamarTerisi,
                    'tersedia' => $kamarTersedia,
                ],
            ]);
        }

        return view('components.admin-page.kelola-kamar', compact(
            'kamars', 'totalKamar', 'kamarTerisi', 'kamarTersedia'
        ));
    }

    // ── Store ──────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => [
                'required', 'string',
                Rule::unique('kamar', 'nomor_kamar')->where('lantai', $request->lantai),
            ],
            'lantai'       => 'required',
            'harga'        => 'required|numeric|min:0',
            'status_kamar' => 'required|in:Tersedia,Terisi,Booking',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'spesifikasi'  => 'nullable|string',
            'fasilitas'    => 'nullable|string',
        ]);

        $data = $request->only('nomor_kamar', 'lantai', 'harga', 'status_kamar', 'spesifikasi', 'fasilitas');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar = Kamar::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil ditambahkan.',
                'kamar'   => [
                    'id_kamar'    => $kamar->id_kamar,
                    'nomor_kamar' => $kamar->nomor_kamar,
                    'lantai'      => $kamar->lantai,
                    'harga'       => $kamar->harga,
                    'harga_fmt'   => number_format($kamar->harga, 0, ',', '.'),
                    'status_kamar'=> $kamar->status_kamar,
                    'gambar'      => $kamar->gambar ? asset('storage/' . $kamar->gambar) : null,
                    'spesifikasi' => $kamar->spesifikasi,
                    'fasilitas'   => $kamar->fasilitas,
                ],
                'stats' => [
                    'total'    => Kamar::count(),
                    'terisi'   => Kamar::where('status_kamar', 'Terisi')->count(),
                    'tersedia' => Kamar::where('status_kamar', 'Tersedia')->count(),
                ],
            ]);
        }

        return redirect()->route('admin.kamar')->with('success', 'Kamar berhasil ditambahkan.');
    }

    // ── Update ─────────────────────────────────────
    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        $request->validate([
            'nomor_kamar' => [
                'required', 'string',
                Rule::unique('kamar', 'nomor_kamar')
                    ->where('lantai', $request->lantai)
                    ->ignore((int) $kamar->id_kamar, 'id_kamar'),
            ],
            'lantai'      => 'required',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'spesifikasi' => 'nullable|string',
            'fasilitas'   => 'nullable|string',
        ]);

        $data = $request->only('nomor_kamar', 'lantai', 'harga', 'spesifikasi', 'fasilitas');

        if ($request->hasFile('gambar')) {
            if ($kamar->gambar) {
                Storage::disk('public')->delete($kamar->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil diperbarui.',
                'kamar'   => [
                    'id_kamar'    => $kamar->id_kamar,
                    'nomor_kamar' => $kamar->nomor_kamar,
                    'lantai'      => $kamar->lantai,
                    'harga'       => $kamar->harga,
                    'harga_fmt'   => number_format($kamar->harga, 0, ',', '.'),
                    'status_kamar'=> $kamar->status_kamar,
                    'gambar'      => $kamar->gambar ? asset('storage/' . $kamar->gambar) : null,
                    'spesifikasi' => $kamar->spesifikasi,
                    'fasilitas'   => $kamar->fasilitas,
                ],
                'stats' => [
                    'total'    => Kamar::count(),
                    'terisi'   => Kamar::where('status_kamar', 'Terisi')->count(),
                    'tersedia' => Kamar::where('status_kamar', 'Tersedia')->count(),
                ],
            ]);
        }

        return redirect()->route('admin.kamar')->with('success', 'Kamar berhasil diperbarui.');
    }

    // ── Destroy ────────────────────────────────────
    public function destroy(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);

        if ($kamar->gambar) {
            Storage::disk('public')->delete($kamar->gambar);
        }

        $kamar->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil dihapus.',
                'stats'   => [
                    'total'    => Kamar::count(),
                    'terisi'   => Kamar::where('status_kamar', 'Terisi')->count(),
                    'tersedia' => Kamar::where('status_kamar', 'Tersedia')->count(),
                ],
            ]);
        }

        return redirect()->route('admin.kamar')->with('success', 'Kamar berhasil dihapus.');
    }

    // ── Kelola Status Kamar (denah) ───────────────
    public function statusIndex(Request $request)
    {
        $lantai = $request->get('lantai', 1);

        $kamars = Kamar::where('lantai', $lantai)
            ->orderBy('urutan')
            ->orderBy('nomor_kamar')
            ->get();

        return view('components.admin-page.kelola-status-kamar', compact('kamars', 'lantai'));
    }

    public function updateStatus(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->status_kamar = $request->status_kamar;
        $kamar->save();

        return response()->json(['success' => true, 'status' => $kamar->status_kamar]);
    }

    // ── Kelola Denah (urutan drag & drop) ─────────
    public function kelolaDenahIndex(Request $request)
    {
        $lantai = $request->get('lantai', 1);

        $kamars = Kamar::where('lantai', $lantai)
            ->orderBy('urutan')
            ->orderBy('nomor_kamar')
            ->get();

        return view('components.admin-page.kelola-denah', compact('kamars', 'lantai'));
    }

    public function simpanUrutan(Request $request)
    {
        $urutanJson = $request->input('urutan');
        $urutanData = json_decode($urutanJson, true);

        if (!$urutanData) {
            return response()->json(['success' => false, 'message' => 'Data urutan tidak valid.']);
        }

        foreach ($urutanData as $idKamar => $urutan) {
            Kamar::where('id_kamar', (int) $idKamar)->update(['urutan' => (int) $urutan]);
        }

        return response()->json(['success' => true]);
    }

    // ── Denah publik (landing page) ───────────────
    public function denahLantai1()
    {
        $kamarsLantai1 = Kamar::where('lantai', '1')
            ->orderBy('urutan')
            ->get()
            ->keyBy('nomor_kamar');

        return view('components.landing-page.denah-lantai-1', compact('kamarsLantai1'));
    }

    public function denahLantai2()
    {
        $kamarsLantai2 = Kamar::where('lantai', '2')
            ->orderBy('urutan')
            ->get()
            ->keyBy('nomor_kamar');

        return view('components.landing-page.denah-lantai-2', compact('kamarsLantai2'));
    }
}
