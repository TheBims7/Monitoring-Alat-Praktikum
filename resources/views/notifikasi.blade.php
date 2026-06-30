<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Monitoring Alat Praktikum</title>
</head>
<body>
    {{-- @include('komponen.pesan') --}}
    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex flex-column h-100">
                <div>
                    <div class="sidebar-logo mt-1">
                        <h3 class="text-light fw-bold mt-1 mb-0">Lab Praktikum</h3>
                    </div>
                    <ul class="sidebar-nav pt-2">
                        <li class="sidebar-item">
                            <a href="dashboard" class="sidebar-link">
                                <i class="bi bi-grid pe-1"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="peminjaman" class="sidebar-link">
                                <i class="bi bi-box-arrow-up pe-1"></i>
                                Peminjaman
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="pengembalian" class="sidebar-link">
                                <i class="bi bi-box-arrow-in-down pe-1"></i>
                                Pengembalian
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="status_alat" class="sidebar-link">
                                <i class="bi bi-clipboard-data pe-1"></i>
                                Status Alat
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ url('alatpraktikum') }}" class="sidebar-link">
                                <i class="bi bi-gear-fill pe-1"></i>
                                Kelola Alat
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="history" class="sidebar-link">
                                <i class="bi bi-clock-history pe-1"></i>
                                History
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="sidebar-footer bg-primary-subtle mt-auto">
                    <a href="notifikasi" class="notif d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-bell-fill pe-1"></i>
                            Notifikasi
                        </div>
                        <span class="badge bg-danger text-light fs-6 rounded-pill
                            {{ $jumlahTerlambat == 0 ? 'd-none' : '' }}">

                            {{ $jumlahTerlambat }}
                        </span>
                    </a>
                </div>
            </div>
        </aside>
        <div class="main">
            <nav class="navbar navbar-expand px-4 justify-content-between">
                <button class="btn" id="sidebar-toggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mt-2 text-dark">
                    Notifikasi Keterlambatan
                </h5>
            </nav>
            <main class="content px-3 py-2 pt-4">
                <div class="container box-container d-flex flex-column gap-3 align-items-start">

                    @foreach($terlambat as $item)

                        @php

                            // waktu sekarang
                            $sekarang = \Carbon\Carbon::now();

                            // waktu pinjam
                            $pinjam = \Carbon\Carbon::parse($item->waktu_peminjaman);

                            // total menit
                            $totalMenit = $pinjam->diffInMinutes($sekarang);

                            // cek lebih dari 5 jam
                            $lebih5Jam = $totalMenit >= 300;

                            // hitung keterlambatan
                            $terlambatMenit = $totalMenit - 300;

                            $jam = floor($terlambatMenit / 60);

                            $menit = $terlambatMenit % 60;

                        @endphp

                        @if($lebih5Jam)

                        <div class="card illustration bg-warning shadow-sm w-auto">

                            <div class="p-4">

                                <h5 class="fw-bold text-dark">
                                    Alat Terlambat Dikembalikan!
                                </h5>

                                <p class="deskripsi mb-0 pt-1 fs-6 text-dark">

                                    Alat dengan ID

                                    <span class="text-danger fw-bold">
                                        {{ $item->alat->id }}
                                        -
                                        {{ $item->alat->nama_alat }}
                                    </span>

                                    terlambat

                                    <span class="fw-bold">
                                        {{ $jam }} jam
                                        {{ $menit }} menit
                                    </span>

                                    dengan Peminjam
                                    
                                    <span class="text-danger fw-bold">
                                        {{ $item->nama_peminjam }}
                                    </span>

                                    mata kuliah

                                    <span class="text-danger fw-bold">
                                        {{ $item->mata_kuliah }}
                                    </span>
                                </p>

                            </div>

                        </div>

                        @endif

                    @endforeach

                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>