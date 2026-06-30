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
                <form class="position-relative pe-lg-3 pe-md-2"  action="{{ url('status_alat') }}" method="get">
                    <input class="search form-control pe-2" type="search" placeholder="Search" name="alat" value="{{ Request::get('alat') }}" oninput="this.form.submit()" aria-label="Search"/>
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y"></i>
                </form>
            </nav>
            <main class="content px-3 py-2 pt-4">
                <div class="container title mt-2">
                    <div class="d-flex justify-content-between">
                        <h2 class="heading-2 text-dark">Status Alat Praktikum</h2>
                        <form method="GET" class="pilih" action="{{ url('status_alat') }}">
                            <input type="hidden" name="alat" value="{{ request('alat') }}">
                            <div class="text-dark mt-1 me-3 fs-6">
                                Menampilkan
                                <select name="perPage" onchange="this.form.submit()" class="border bg-light border-secondary rounded mx-1 px-2 py-1 text-dark" style="cursor: pointer" aria-label="Entries per page">
                                    <option value="10" {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
                                    <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                                </select>
                                data
                            </div>
                        </form>
                    </div>
                </div>
                <div id="table-status">
                    @include('partials.status_table')
                </div>
                <div class="paginator mt-4 mx-3">
                    @if(method_exists($data, 'links'))
                        {{ $data->links() }}
                    @endif
                </div>
            </main>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>