<?php

namespace App\Http\Controllers;

use App\Models\Alatpraktikum;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class peminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with('alat')->latest()->get();
        
        return view('peminjaman', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function check(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string'
        ]);

        $qrData = $request->qr_data;

        // Cari alat
        $alat = Alatpraktikum::where('id', (string) $qrData)->first();

        if (!$alat) {
            return response()->json([
                'success' => false,
                'message' => 'Alat tidak ditemukan.'
            ],404);
        }

        if ($alat->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Alat sedang dipinjam.'
            ],400);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $alat->id,
                'nama_alat' => $alat->nama_alat
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * Fungsi ini untuk memproses peminjaman dari QR Code
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->validate([
                'qr_data' => 'required|string',
                'nama_peminjam' => 'required|string|max:100',
                'mata_kuliah' => 'required|string|max:100'
            ]);

            $qrData = $request->qr_data;

            // Cari alat
            $alat = Alatpraktikum::where('id', (string) $qrData)->first();

            // Validasi alat
            if (!$alat) {

                return response()->json([
                    'success' => false,
                    'message' => 'Alat tidak ditemukan'
                ], 404);
            }

            // Cek stok
            if ($alat->stok <= 0) {

                return response()->json([
                    'success' => false,
                    'message' => 'Alat sudah dipinjam'
                ], 400);
            }

            // Update alat
            $alat->stok = 0;
            $alat->status = 'Dipinjam';

            $alat->save();

            // Simpan peminjaman
            $peminjaman = Peminjaman::create([
                'id_alat' => $alat->id,
                'nama_peminjam' => $request->nama_peminjam,
                'mata_kuliah' => $request->mata_kuliah,
                'waktu_peminjaman' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman Alat Praktikum Berhasil!',
                'data' => [
                    'nama_alat' => $alat->nama_alat,
                    'nama_peminjam' => $peminjaman->nama_peminjam,
                    'mata_kuliah' => $peminjaman->mata_kuliah,
                    'waktu_peminjaman' => $peminjaman->waktu_peminjaman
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}