<?php

namespace App\Http\Controllers;

use App\Models\Alatpraktikum;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class pengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengembalian = Pengembalian::with('pinjam')->latest()->get();
        
        return view('pengembalian', compact('pengembalian'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->validate([
                'qr_data' => 'required|string'
            ]);

            $qrData = trim($request->qr_data);

            // Cari alat
            $alat = Alatpraktikum::where('id', (string) $qrData)->first();
            $pinjam = Peminjaman::where('id_alat', $qrData)
                    ->whereDoesntHave('pengembalian')
                    ->latest()
                    ->first();

            // Validasi alat
            if (!$alat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alat tidak ditemukan'
                ], 404);
            }

            // Cek stok
            if ($alat->stok >= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alat tidak sedang dipinjam'
                ], 400);
            }

            if (!$pinjam) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman tidak ditemukan'
                ], 404);
            }

            // Validasi status
            if ($alat->status == 'Tersedia') {
                return response()->json([
                    'success' => false,
                    'message' => 'Alat sudah tersedia'
                ], 400);
            }

            // Update alat
            $alat->stok = 1;
            $alat->status = 'Tersedia';

            $alat->save();

            // Hitung keterlambatan
            $totalMenitPinjam = $pinjam->waktu_peminjaman->diffInMinutes(now());

            // batas maksimal 5 jam
            $batasMenit = 5 * 60;

            if ($totalMenitPinjam > $batasMenit) {
                $menitTerlambat = $totalMenitPinjam - $batasMenit;
                $jam = floor($menitTerlambat / 60);
                $menit = $menitTerlambat % 60;

                if ($jam > 0) {
                    $keterlambatan = $jam . ' jam ' . $menit . ' menit';
                } else {
                    $keterlambatan = $menit . ' menit';
                }
            } else {
                $keterlambatan = '0 menit';
            }

            // Simpan pengembalian
            $pengembalian = Pengembalian::create([
                'id_alat' => $alat->id,
                'id_peminjaman' => $pinjam->id,
                'waktu_pengembalian' => now(),
                'keterlambatan' => $keterlambatan
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pengembalian Alat Praktikum Berhasil',
                'data' => [
                    'nama_alat' => $alat->nama_alat,
                    'keterlambatan' => $keterlambatan,
                    'waktu_pengembalian' => $pengembalian->waktu_pengembalian
                ]
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function history(Request $request)
    {
        $search = $request->search;

        $data = Pengembalian::with(['alat', 'pinjam'])
            ->when($search, function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                ->orWhereHas('alat', function ($q) use ($search) {
                    $q->where('nama_alat', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
                })
                ->orWhereHas('pinjam', function ($q) use ($search) {
                    $q->where('nama_peminjam', 'like', "%{$search}%")
                    ->orWhere('mata_kuliah', 'like', "%{$search}%")
                    ->orWhere('waktu_peminjaman', 'like', "%{$search}%");
                });
            })
        ->latest()
        ->get();

        return view('history', compact('data'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data pengembalian
        $pengembalian = Pengembalian::findOrFail($id);

        // Ambil id peminjaman
        $idPeminjaman = $pengembalian->id_peminjaman;

        // Hapus pengembalian
        $pengembalian->delete();

        // Hapus peminjaman yang terhubung
        Peminjaman::where('id', $idPeminjaman)->delete();

        return redirect()->to('history')
            ->with('success', 'Berhasil melakukan hapus data');
    }

    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;

        $pengembalian = Pengembalian::whereIn('id', $ids)->get();

        foreach ($pengembalian as $item) {

            // hapus peminjaman terkait
            Peminjaman::where('id', $item->id_peminjaman)
                ->delete();

            // hapus pengembalian
            $item->delete();
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function cekTerlambat()
    {
        // ambil peminjaman terbaru setiap alat
        $peminjamanTerbaru = Peminjaman::with('alat')
            ->latest('id') // ambil terbaru
            ->get() // ambil data dulu
            ->unique('id_alat'); // hindari duplicate alat

        // filter yang BELUM dikembalikan
        $terlambat = $peminjamanTerbaru->filter(function ($item) {

            return !Pengembalian::where('id_peminjaman', $item->id)
                ->exists();

        })->values();

        return response()->json($terlambat);
    }

    public function notifikasi()
    {
        // ambil peminjaman terbaru tiap alat
        $peminjamanTerbaru = Peminjaman::with('alat')
            ->latest('id')
            ->get()
            ->unique('id_alat');

        // filter yang belum dikembalikan
        $terlambat = $peminjamanTerbaru->filter(function ($item) {

            return !Pengembalian::where('id_peminjaman',$item->id)
                ->exists();

        })->values();

        return view('notifikasi', compact('terlambat'));
    }
}
