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
                <form class="position-relative pe-lg-3 pe-md-2" action="{{ url('alatpraktikum') }}" method="get">
                    <input class="search form-control pe-2" type="search" placeholder="Search" name="alat" value="{{ Request::get('alat') }}" oninput="this.form.submit()" aria-label="Search"/>
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y"></i>
                </form>
            </nav>
            <main class="content px-3 py-2 pt-4">
                <div class="container title mt-3">
                    <div class="d-flex justify-content-between">
                        <h2 class="kelola text-dark">Kelola Alat Praktikum</h2>
                        <a href="{{ url('alatpraktikum/create') }}" class="tambah btn btn-primary text-light p-2 px-3"><i class="bi bi-plus-circle-fill pe-sm-2"></i><span class="d-none d-sm-inline">Tambah Alat</span></a>
                    </div>
                    <div class="d-flex justify-content-between">
                        <form method="GET" action="{{ url('alatpraktikum') }}">
                            <div class="text-dark fs-6">
                                Menampilkan
                                <select name="perPage" onchange="this.form.submit()" class="border bg-light border-secondary rounded mx-1 px-2 py-1 text-dark" style="cursor: pointer" aria-label="Entries per page">
                                    <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
                                </select>
                                data
                            </div>
                        </form>
                        <div class="d-flex gap-2">
                            <button class="bg-secondary border-0 px-3 px-sm-4 py-1 fs-6 rounded" title="Print Table" id="printBtn"><i class="bi bi-printer d-sm-none"></i><span class="d-none d-sm-inline">Print</span></button>
                            <button class="bg-secondary border-0 px-3 px-sm-4 py-1 fs-6 rounded" title="Export as Excel" id="excelBtn"><i class="bi bi-file-earmark-spreadsheet d-sm-none"></i><span class="d-none d-sm-inline">Excel</span></button>
                        </div>
                    </div>
                </div>
                <div class="alat mx-2 mt-3 rounded overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-secondary table-striped table-hover mb-0 pl-2">
                            <thead class="table-dark">
                                <tr>
                                    <th class="id col-md-1">No</th>
                                    <th class="col-md-2">ID Alat</th>
                                    <th class="col-md-4 col-xl-6">Nama Alat</th>
                                    <th class="col-md-auto text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                <?php  $i = method_exists($data, 'firstItem') ? $data->firstItem() : 1; ?>
                                @foreach ($data as $item)
                                <tr>
                                    <td class="id">{{ $i }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->nama_alat }}</td>
                                    <td class="center">
                                        <a href='{{ url('alatpraktikum/'.$item->id.'/show') }}' class="btn btn-primary text-light p-1 px-3 me-1"><i class="bi bi-qr-code pe-sm-1"></i><span class="d-none d-sm-inline">QR</span></a>
                                        <a href='{{ url('alatpraktikum/'.$item->id.'/edit') }}' class="btn btn-warning p-1 px-3 me-1"><i class="bi bi-pencil-square pe-sm-1"></i><span class="d-none d-sm-inline">Edit</span></a>
                                        <form id="formHapus{{ $item->id }}" class="d-inline" action="{{ url('alatpraktikum/'.$item->id) }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="openHapusModal('{{ $item->id }}', '{{ $item->nama_alat }}')" class="btn btn-danger text-light p-1 px-3"><i class="bi bi-trash-fill pe-sm-1"></i><span class="d-none d-sm-inline">Hapus</span></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php $i++ ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-light text-dark">
                            <div class="modal-header">
                                <h4 class="modal-title fs-5" id="hapusModalLabel">Konfirmasi Hapus</h4>
                            </div>
                            <div class="modal-body fs-6">
                                Yakin ingin menghapus data ini? <br>
                                <span id="popupText" class="text-danger fw-bold"></span>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary p-1 px-3 fs-6 text-light" data-bs-dismiss="modal">Batal</button>
                                <button type="button" id="btnHapusConfirm" class="btn btn-danger p-1 px-3 fs-6 text-light">Ya, Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="paginator mt-4 mx-3">
                    @if(method_exists($data, 'links'))
                        {{ $data->links() }}
                    @endif
                </div>
            </main>
        </div>
    </div>
    <script>
        const alat = @json(method_exists($data, 'items') ? $data->items() : $data);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>