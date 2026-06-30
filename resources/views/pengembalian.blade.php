<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Monitoring Alat Praktikum</title>
</head>
<body>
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
            <nav class="navbar navbar-expand px-4">
                <button class="btn" id="sidebar-toggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
            </nav>
            <main class="content px-3 py-2 justify-content-center align-items-center d-flex">
                <div class="container-fluid pt-3 pb-3">
                    <div class="card illustration">
                        <div class="row p-3 m-1">
                            <h2 class="text-center pt-2 pb-3">Pengembalian Alat dengan QR Code</h2>
                            <div class="method-selector d-flex g-10 p-1">
                                <button class="method-btn active" id="cameraMethodBtn">
                                    <i class="bi bi-camera-fill pe-1 fs-5 position-relative" style="top: 1px;"></i>
                                    Gunakan Kamera
                                </button>
                                <button class="method-btn" id="uploadMethodBtn">
                                    <i class="bi bi-cloud-arrow-up-fill pe-1 position-relative fs-5" style="top: 2px;"></i>
                                    Upload QR-Code
                                </button>
                            </div>

                            <!-- Area Kamera -->
                            <div class="camera-area" id="cameraArea">
                                <div class="camera-box">
                                    <video id="qrVideo" autoplay playsinline></video>
                                    <div class="scan-overlay">
                                        <div class="scan-frame">
                                            <div class="scan-line"></div>
                                        </div>
                                    </div>
                                    <canvas id="qrCanvas" style="display: none;"></canvas>
                                </div>
                                <div class="camera-controls mt-3">
                                    <button class="btn btn-primary" id="switchCameraBtn">
                                        <i class="bi bi-arrow-repeat"></i> Ganti Kamera
                                    </button>
                                    <button class="btn btn-danger" id="stopCameraBtn">
                                        <i class="bi bi-camera-video-off"></i> Hentikan Kamera
                                    </button>
                                    <button class="btn btn-success" id="startCameraBtn" style="display: none;">
                                        <i class="bi bi-camera-video"></i> Mulai Kamera
                                    </button>
                                </div>
                            </div>

                            <!-- Area Upload Gambar -->
                            <div class="upload-area" id="uploadArea" style="display: none;">
                                <div class="upload-box" id="dropZone">
                                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='3' width='5' height='5'%3E%3C/rect%3E%3Crect x='16' y='3' width='5' height='5'%3E%3C/rect%3E%3Crect x='3' y='16' width='5' height='5'%3E%3C/rect%3E%3Cpath d='M21 16h-3v3'%3E%3C/path%3E%3Cpath d='M21 21v.01'%3E%3C/path%3E%3Cpath d='M12 7v3a2 2 0 0 1-2 2H7'%3E%3C/path%3E%3Cpath d='M3 12h.01'%3E%3C/path%3E%3Cpath d='M12 3h.01'%3E%3C/path%3E%3Cpath d='M12 16v.01'%3E%3C/path%3E%3Cpath d='M16 12h1'%3E%3C/path%3E%3Cpath d='M21 12v.01'%3E%3C/path%3E%3Cpath d='M12 21v-1'%3E%3C/path%3E%3C/svg%3E" alt="QR Code">
                                    <p>Klik atau taruh file qr-code di sini</p>
                                    <input type="file" id="qrFileInput" accept="image/*" hidden>
                                    <button class="select-btn" id="selectFileBtn">Pilih File</button>
                                </div>

                                <div class="preview-area" id="uploadPreviewArea" style="display: none;">
                                    <div class="preview-container">
                                        <img id="uploadPreviewImage" src="#" alt="Preview QR Code">
                                        <button class="remove-btn" id="removeUploadBtn">&times;</button>
                                    </div>
                                    <div class="pt-4">
                                        <button class="capture-btn btn btn-outline-primary" id="scanUploadBtn">Kembalikan Alat</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://unpkg.com/jsqr@1.4.0/dist/jsQR.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>