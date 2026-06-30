<?php

namespace App\Providers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {

            $peminjamanTerbaru = Peminjaman::with('alat')
                ->orderByDesc('id')
                ->get()
                ->groupBy('id_alat')
                ->map(function ($item) {
                    return $item->first();
                });

            $terlambat = $peminjamanTerbaru->filter(function ($item) {

                // cek belum dikembalikan
                $belumKembali = !Pengembalian::where(
                    'id_peminjaman',
                    $item->id
                )->exists();

                // hitung selisih waktu
                $lebih5Jam =
                    \Carbon\Carbon::parse($item->waktu_peminjaman)
                    ->diffInHours(now()) >= 5;

                return $belumKembali && $lebih5Jam;

            })->values();

            $jumlahTerlambat = $terlambat->count();

            $view->with([
                'terlambat' => $terlambat,
                'jumlahTerlambat' => $jumlahTerlambat
            ]);

        });
    }
}
