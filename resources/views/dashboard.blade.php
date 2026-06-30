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
    @include('komponen.pesan')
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
                <form class="position-relative pe-lg-3 pe-md-2" action="{{ url('dashboard') }}" method="get">
                    <input class="search form-control pe-2" type="search" placeholder="Search" name="alat" value="{{ Request::get('alat') }}" oninput="this.form.submit()" aria-label="Search"/>
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y"></i>
                </form>
            </nav>
            <main class="content px-3 py-2 pt-4">
                <div class="container dashboard">
                    <div class="row">
                        <div class="card flex-fill border-0 illustration">
                            <div class="p-3 pt-4 m-1">
                                <h4>Selamat Datang di Sistem Monitoring Alat Praktikum</h4>
                                <p class="deskripsi mb-0 pt-2 pb-2">
                                    Sistem Monitoring Alat Praktikum adalah sistem yang digunakan untuk memantau dan mengelola alat praktikum secara digital menggunakan teknologi IoT yaitu berbasis QR-Code dan RFID. 
                                    Sistem ini membantu dalam mengetahui ketersediaan, peminjaman, pengembalian, serta riwayat peminjaman alat sehingga proses pengelolaan inventaris laboratorium menjadi lebih efektif, cepat, dan terorganisir.
                                </p>
                            </div>               
                        </div>
                    </div>
                </div>
                <div class="title container mt-5">
                    <div class="row g-3">
                        <div class="col-lg-3 col-sm-6">
                            <div class="card flex-fill illustration shadow-sm border-0">
                                <div class="card-body text-center fw-bold">
                                    <i class="bi bi-boxes mb-2 mb-md-3 text-primary"></i>
                                    <h4 class="fs-5">Total Alat Praktikum</h4>
                                    <h5 class="text-primary fw-bold">
                                        {{ $totalAlat }} Alat
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="card flex-fill illustration shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-clipboard-check-fill mb-2 mb-md-3 text-success"></i>
                                    <h4 class="fs-5">Total Alat Tersedia</h4>
                                    <h5 class="text-success fw-bold">
                                        {{ $totalTersedia }} Alat
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="card flex-fill illustration shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-clipboard-x-fill mb-2 mb-md-3 text-danger"></i>
                                    <h4 class="fs-5">Total Alat Dipinjam</h4>
                                    <h5 class="text-danger fw-bold">
                                       {{ $totalDipinjam }} Alat
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="card flex-fill illustration shadow-sm border-0">
                                <div class="card-body text-center">
                                    <i class="bi bi-clock-history mb-2 mb-md-3 text-secondary"></i>
                                    <h4 class="fs-5">Total Riwayat Pinjam</h4>
                                    <h5 class="text-secondary fw-bold">
                                       {{ $totalHistory }} Riwayat
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alat mt-4 mb-3 rounded overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-secondary table-striped mb-0 pl-2">
                            <thead class="tabel table-dark">
                                <tr>
                                    <th class="id col-md-1">No</th>
                                    <th class="col-md-3">Nama Alat</th>
                                    <th class="col-md-3">Stok Alat Tersedia</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                @foreach ($data as $item)
                                <tr>
                                    <td class="id">{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_alat }}</td>
                                    <td>{{ $item->total_stok }} Alat</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>