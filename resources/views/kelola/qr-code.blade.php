<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                            <a href="{{ url('dashboard') }}" class="sidebar-link">
                                <i class="bi bi-grid pe-1"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ url('peminjaman') }}" class="sidebar-link">
                                <i class="bi bi-box-arrow-up pe-1"></i>
                                Peminjaman
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ url('pengembalian') }}" class="sidebar-link">
                                <i class="bi bi-box-arrow-in-down pe-1"></i>
                                Pengembalian
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ url('status_alat') }}" class="sidebar-link">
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
                            <a href="{{ url('history') }}" class="sidebar-link">
                                <i class="bi bi-clock-history pe-1"></i>
                                History
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="sidebar-footer bg-primary-subtle mt-auto">
                    <a href="{{ url('notifikasi') }}" class="notif d-flex justify-content-between align-items-center">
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
            <nav class="navbar navbar-expand px-4">
                <button class="btn" id="sidebar-toggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
            </nav> 
            <main class="px-3 py-2 justify-content-center align-items-center d-flex">
                <div class="container-fluid pt-3 pb-3">
                    <div class="row p-3 m-1 text-center">
                        <h2 class="pt-1 pb-2 text-black fw-bold">QR Code Alat</h2>
                        <div class="preview-container">
                            <canvas id="canvas" width="400" height="400"></canvas>
                        </div>
                        <div class="pt-3">
                            <button onclick="downloadQR()" class="capture-btn btn btn-outline-primary">Download QR Code</button>
                        </div>
                    </div>
                </div>
            </main>    
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.0/build/qrcode.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        const qrData = @json($item->id);
    </script>
</body>
</html>