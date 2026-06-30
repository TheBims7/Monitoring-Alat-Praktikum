//Sidebar
const sidebarToggle = document.querySelector("#sidebar-toggle");
sidebarToggle.addEventListener("click", function(){
    document.querySelector("#sidebar").classList.toggle("collapsed")
    document.querySelector(".main").classList.toggle("full")
});

document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const cameraMethodBtn = document.getElementById('cameraMethodBtn');
    const uploadMethodBtn = document.getElementById('uploadMethodBtn');
    const uploadArea = document.getElementById('uploadArea');
    const cameraArea = document.getElementById('cameraArea');
    
    // Camera Elements
    const video = document.getElementById('qrVideo');
    const canvas = document.getElementById('qrCanvas');
    const ctx = canvas.getContext('2d');
    const switchCameraBtn = document.getElementById('switchCameraBtn');
    const stopCameraBtn = document.getElementById('stopCameraBtn');
    const startCameraBtn = document.getElementById('startCameraBtn');

    // Upload Elements
    const dropZone = document.getElementById('dropZone');
    const qrFileInput = document.getElementById('qrFileInput');
    const selectFileBtn = document.getElementById('selectFileBtn');
    const uploadPreviewArea = document.getElementById('uploadPreviewArea');
    const uploadPreviewImage = document.getElementById('uploadPreviewImage');
    const removeUploadBtn = document.getElementById('removeUploadBtn');
    const scanUploadBtn = document.getElementById('scanUploadBtn');

    // Variables for camera
    const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

    let currentCamera = isMobile ? 'environment' : 'user'; // 'environment' = back, 'user' = front
    let currentStream = null;
    let scanInterval = null;
    let lastScannedData = '';
    let isProcessing = false;
    let currentMethod = 'camera';

    // URL untuk request (gunakan route Laravel)
    const CHECK_URL = "/peminjaman/check";
    const BORROW_URL_Pinjam = '/peminjaman/borrow';
    const BORROW_URL_Kembalikan = '/pengembalian/borrow';

    // Ambil CSRF Token dari meta tag
    function getCsrfToken() {
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        
        return tokenMeta ? tokenMeta.getAttribute('content') : '';
    }

    // Saat tombol kamera diklik
    cameraMethodBtn.addEventListener('click', function() {
        switchMethod('camera');  // Pindah ke mode kamera
    });

    // Saat tombol upload diklik
    uploadMethodBtn.addEventListener('click', function() {
        switchMethod('upload');   // Pindah ke mode upload
    });

    // Fungsi untuk berpindah antara scan pakai kamera atau upload gambar
    function switchMethod(method) {
        
        // LANGKAH 1: Cek apakah pilihan valid
        if (method !== 'camera' && method !== 'upload') {
            console.error('Method tidak valid:', method);
            return; // Hentikan fungsi jika pilihan salah
        }
        
        // LANGKAH 2: Simpan pilihan saat ini
        currentMethod = method;
        
        // LANGKAH 3: Ubah tampilan tombol (yang aktif jadi beda warna)
        if (cameraMethodBtn && uploadMethodBtn) {
            cameraMethodBtn.classList.toggle('active', method === 'camera');
            uploadMethodBtn.classList.toggle('active', method === 'upload');
        }
        
        // LANGKAH 4: Tampilkan area yang sesuai, sembunyikan yang lain
        if (cameraArea && uploadArea) {
            if (method === 'camera') {
                cameraArea.style.display = 'block';   // Tampilkan kamera
                uploadArea.style.display = 'none';    // Sembunyikan upload
            } else {
                cameraArea.style.display = 'none';    // Sembunyikan kamera
                uploadArea.style.display = 'block';   // Tampilkan upload
            }
        }
        
        // LANGKAH 5: Hidupkan atau matikan kamera
        if (method === 'camera') {
            startCamera();  // Hidupkan kamera
        } else {
            stopCamera();   // Matikan kamera (hemat baterai)
            
            // Hentikan proses scanning
            if (scanInterval) {
                clearInterval(scanInterval);
                scanInterval = null;
            }
        }
        
        // LANGKAH 6: Simpan pilihan user (biar ingat next time)
        localStorage.setItem('preferredScanMethod', method);
    }

    // ============ CAMERA FUNCTIONS ============
    async function startCamera() {
        const videoElement = video;

        try {
            // Stop existing stream if any
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
            }
            
            const constraints = {
                video: {
                    facingMode: currentCamera 
                }
            };
            
            try {
                currentStream = await navigator.mediaDevices.getUserMedia(constraints);
            } catch (err) {
                // Fallback: tanpa facingMode
                console.log('Fallback to default camera');
                currentStream = await navigator.mediaDevices.getUserMedia({ video: true });
            }
            
            videoElement.srcObject = currentStream;

            // Mirror hanya kamera depan
            if (currentCamera === 'user') {
                videoElement.classList.add('mirror');
            } else {
                videoElement.classList.remove('mirror');
            }

            // Tunggu video siap
            await new Promise((resolve) => {
                videoElement.onloadedmetadata = () => {
                    videoElement.play();
                    resolve();
                };
            });
            
            // Start scanning
            startScanning();
            
        } catch (err) {
            console.error('Camera error:', err);

            if (err.name === 'NotAllowedError') {
               showError('Izin kamera ditolak! Silakan izinkan akses kamera di browser.');
            } else if (err.name === 'NotFoundError') {
               showError('Tidak menemukan kamera di perangkat Anda.');
            } else if (err.name === 'NotReadableError') {
               showError('Kamera sedang digunakan oleh aplikasi lain.');
            } else if (err.name === 'OverconstrainedError') {
               showError('Tidak bisa mengakses kamera belakang, coba gunakan upload gambar saja.');
            } else {
               showError('Gagal mengakses kamera: ' + err.message);
            }
        }
    }

    async function stopCamera() {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
            currentStream = null;
        }
        video.srcObject = null;
        if (scanInterval) {
            clearInterval(scanInterval);
            scanInterval = null;
        }
    }

    // Memulai Proses Scan
    function startScanning() {
        if (scanInterval) {
            clearInterval(scanInterval);
        }
        
        scanInterval = setInterval(() => {
            if (video.readyState === video.HAVE_ENOUGH_DATA && video.videoWidth > 0) {
                scanQRCodeFromVideo();
            }
        }, 500);
    }

    // Membaca QR dari Video
    function scanQRCodeFromVideo() {
        if (!video.videoWidth || !video.videoHeight) return;
        if (isProcessing) return;
        
        // Set canvas size
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Draw video frame to canvas
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Get image data
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        
        // Scan QR code using jsQR (make sure jsQR library is loaded)
        if (typeof jsQR !== 'undefined') {
            const code = jsQR(imageData.data, canvas.width, canvas.height);
            
            if (code && code.data !== lastScannedData) {
                lastScannedData = code.data;
                clearInterval(scanInterval);

                // Langsung kirim ke database
                if (window.location.pathname === '/peminjaman') {
                    sendBorrowRequest(code.data);
                } else if (window.location.pathname === '/pengembalian') {
                    sendReturnRequest(code.data);
                }
            }
        }
    }

    /// ============ FUNGSI KIRIM REQUEST KE SERVER ============
    async function sendBorrowRequest(qrData) {
        if (isProcessing) return;
        
        isProcessing = true;

        try {

            // =====================
            // CEK ALAT
            // =====================

            Swal.fire({
                title:'Memeriksa...',
                text:'Mengecek status alat',
                allowOutsideClick:false,
                didOpen:()=>Swal.showLoading()
            });

            const checkResponse = await fetch(CHECK_URL,{

                method:'POST',

                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':getCsrfToken()
                },

                body:JSON.stringify({
                    qr_data:qrData
                })

            });

            let checkResult;

            try {
                checkResult = await checkResponse.json();
            } catch {
                throw new Error('Response bukan JSON');
            }

            Swal.close();

            if(!checkResponse.ok || !checkResult.success){

                Swal.fire({
                    icon:'error',
                    title:'Gagal',
                    text:checkResult.message,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                }).then(()=>{
                    startScanning();
                });

                return;
            }

            // =====================
            // FORM
            // =====================

            // Popup Form
            const form = await Swal.fire({
                title: 'Form Peminjaman',

                html: `
                    <div class="mb-3 text-start">
                        <label class="form-label">
                            Nama Alat
                        </label>
                        <input
                            class="form-control"
                            value="${checkResult.data.nama_alat}"
                            readonly>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Nama Peminjam</label>
                        <input
                            type="text"
                            id="nama_peminjam"
                            class="form-control"
                            placeholder="Masukkan Nama Peminjam">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Mata Kuliah</label>
                        <input
                            type="text"
                            id="mata_kuliah"
                            class="form-control"
                            placeholder="Masukkan Mata Kuliah">
                    </div>
                `,

                showCancelButton: true,
                cancelButtonText: 'Batal',
                confirmButtonText: 'Pinjam',
                cancelButtonColor: '#f10c23',
                confirmButtonColor: '#09e71b',
                focusConfirm: false,
                reverseButtons: true,

                preConfirm: () => {
                    const nama = document.getElementById('nama_peminjam').value.trim();
                    const mataKuliah = document.getElementById('mata_kuliah').value.trim();

                    if (!nama || !mataKuliah) {
                        Swal.showValidationMessage(
                            'Nama Peminjam dan Mata Kuliah wajib diisi!'
                        );
                        return false;
                    }

                    return {
                        nama_peminjam: nama,
                        mata_kuliah: mataKuliah
                    };
                }
            });

            if (!form.isConfirmed) {
                startScanning();
                return;
            }

            // Loading
            Swal.fire({
                title: 'Memproses...',
                text: 'Mengirim data peminjaman ke server',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
    
            // Request ke Laravel
            const saveResponse = await fetch(BORROW_URL_Pinjam, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({
                    qr_data: qrData,
                    nama_peminjam: form.value.nama_peminjam,
                    mata_kuliah: form.value.mata_kuliah
                })
            });

            let saveResult;

            try {
                saveResult = await saveResponse.json();
            } catch {
                throw new Error('Response bukan JSON');
            }

            Swal.close();
            
            if (saveResponse.ok && saveResult.success) {

                Swal.fire({
                    title: 'Berhasil!',
                    text: saveResult.message,
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then(() => {
                    startScanning();
                    resetUpload();
                });

                // Getar jika support
                if (navigator.vibrate) {
                    navigator.vibrate([200, 100, 200]);
                }
                
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: saveResult.message || 'Terjadi kesalahan. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                }).then(() => {
                    startScanning();
                });
            }
            
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error!',
                text: error.message || 'Gagal terhubung ke server. Periksa koneksi internet Anda.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK'
            }).then(() => {
                startScanning();
            });
            
        } finally {
            isProcessing = false;

            setTimeout(() => {
                lastScannedData = '';
            }, 3000);
        }
    }

    async function sendReturnRequest(qrData) {
        if (isProcessing) return;
        
        isProcessing = true;
        
        // Tampilkan loading
        Swal.fire({
            title: 'Memproses...',
            text: 'Mengirim data pengembalian ke server',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        try {
            const response = await fetch(BORROW_URL_Kembalikan, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify({
                    qr_data: qrData
                })
            });

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error('Response bukan JSON');
            }

            Swal.close();
            
            if (response.ok && result.success) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: result.message,
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then(() => {
                    startScanning();
                    resetUpload();
                });
                
                // Getar jika support
                if (navigator.vibrate) {
                    navigator.vibrate([200, 100, 200]);
                }
                
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: result.message || 'Terjadi kesalahan. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'OK'
                }).then(() => {
                    startScanning();
                });
            }
            
        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error!',
                text: error.message || 'Gagal terhubung ke server. Periksa koneksi internet Anda.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'OK'
            }).then(() => {
                startScanning();
            });
            
        } finally {
            isProcessing = false;

            setTimeout(() => {
                lastScannedData = '';
            }, 3000);
        }
    }

    // Ganti Kamera
    switchCameraBtn.addEventListener('click', async () => {
        currentCamera = currentCamera === 'environment' ? 'user' : 'environment';
        await startCamera();
    });

    // Hentikan Kamera
    stopCameraBtn.addEventListener('click', () => {
        stopCamera();
        stopCameraBtn.style.display = 'none';
        startCameraBtn.style.display = 'inline-block';
    });

    // Mulai Kamera
    startCameraBtn.addEventListener('click', () => {
        startCamera();
        setTimeout(function() {
            startCameraBtn.style.display = 'none';
            stopCameraBtn.style.display = 'inline-block';
        }, 500);
    });

    // ============ UPLOAD FUNCTIONS ============
    // Click to upload/Buka File Explorer
    dropZone.addEventListener('click', () => qrFileInput.click());
    selectFileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        qrFileInput.click();
    });

    // Drag and drop/Taruh File
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleUploadFile(files[0]);
        }
    });

    // File input change
    qrFileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleUploadFile(e.target.files[0]);
        }
    });

    // Remove uploaded image
    removeUploadBtn.addEventListener('click', () => {
        resetUpload();
    });

    // Scan uploaded QR code button
    scanUploadBtn.addEventListener('click', () => {
        if (uploadPreviewImage.src && uploadPreviewImage.src !== '#') {
            processUploadedQRCode(uploadPreviewImage.src);
        } else {
            showError('Silakan upload gambar QR Code terlebih dahulu');
        }
    });

    // Proses File yang Dipilih
    function handleUploadFile(file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            showError('File yang dipilih bukan gambar!');
            return;
        }
        
        // Validate file size (max 10MB)
        if (file.size > 10 * 1024 * 1024) {
            showError('Ukuran file maksimal 10MB!');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = (e) => {
            uploadPreviewImage.src = e.target.result;
            uploadPreviewArea.style.display = 'block';
            dropZone.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function processUploadedQRCode(imageData) {
        if (isProcessing) return;

        Swal.fire({
            title: 'Memproses...',
            text: 'Membaca QR Code dari gambar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const image = new Image();
        image.src = imageData;
        
        image.onload = () => {
            const tempCanvas = document.createElement('canvas');
            const tempCtx = tempCanvas.getContext('2d');
            
            tempCanvas.width = image.width;
            tempCanvas.height = image.height;
            tempCtx.drawImage(image, 0, 0);
            
            const imageDataObj = tempCtx.getImageData(0, 0, tempCanvas.width, tempCanvas.height);
            
            if (typeof jsQR !== 'undefined') {
                let code = jsQR(imageDataObj.data, tempCanvas.width, tempCanvas.height);
                
                // If not found, try inverted
                if (!code) {
                    const invertedData = invertImageData(imageDataObj);
                    code = jsQR(invertedData.data, tempCanvas.width, tempCanvas.height);
                }
                
                Swal.close();
                
                if (code) {
                    if (window.location.pathname === '/peminjaman') {
                    sendBorrowRequest(code.data);
                    } else if (window.location.pathname === '/pengembalian') {
                        sendReturnRequest(code.data);
                    }
                } else {
                    showError('Tidak dapat menemukan QR Code dalam gambar. Pastikan gambar jelas.');
                }
            } else {
                Swal.close();
                showError('Library QR scanner belum dimuat.');
            }
        };
        
        image.onerror = () => {
            Swal.close();
            showError('Gagal memuat gambar!');
        };
    }

    // Membalik Warna
    function invertImageData(imageData) {
        const data = imageData.data;
        for (let i = 0; i < data.length; i += 4) {
            data[i] = 255 - data[i];
            data[i + 1] = 255 - data[i + 1];
            data[i + 2] = 255 - data[i + 2];
        }
        return imageData;
    }

    //untuk mereset qr upload
    function resetUpload() {
        uploadPreviewArea.style.display = 'none';
        dropZone.style.display = 'block'; // or 'block' depending on your CSS
        qrFileInput.value = '';
        uploadPreviewImage.src = '#';
    }

    // Tampilkan Error
    function showError(message) {
        // Use SweetAlert or your preferred notification
        Swal.fire({
            title: 'Error!',
            text: message,
            icon: 'error',
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'OK'
        });
    }

    // ============ INITIALIZATION ============
    // Auto start camera when page loads with camera method active
    if (cameraMethodBtn.classList.contains('active')) {
        startCamera();
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', () => {
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
        }
        if (scanInterval) {
            clearInterval(scanInterval);
        }
    });
});

//Download Excel
function exportExcel() {

    const rows = [
        ['No', 'ID Alat', 'Nama Alat'],
        ...alat.map((item, index) => [
            index + 1,
            item.id,
            item.nama_alat
        ])
    ];

    let html = `<table><tbody>`;

    rows.forEach(row => {
        html += "<tr>";
        row.forEach(cell => {
            html += `<td>${cell}</td>`;
        });
        html += "</tr>";
    });

    html += `</tbody></table>`;

    let uri = 'data:application/vnd.ms-excel;base64,';
    let template = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" 
              xmlns:x="urn:schemas-microsoft-com:office:excel" 
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <!--[if gte mso 9]>
            <xml>
                <x:ExcelWorkbook>
                    <x:ExcelWorksheets>
                        <x:ExcelWorksheet>
                            <x:Name>Sheet1</x:Name>
                            <x:WorksheetOptions>
                                <x:DisplayGridlines/>
                            </x:WorksheetOptions>
                        </x:ExcelWorksheet>
                    </x:ExcelWorksheets>
                </x:ExcelWorkbook>
            </xml>
            <![endif]-->
        </head>
        <body>${html}</body>
        </html>
    `;

    function base64(s) {
        return window.btoa(unescape(encodeURIComponent(s)));
    }

    const link = document.createElement("a");

    link.href = uri + base64(template);
    link.download = "data_alat.xls";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

//Download PDF
function printTable() {

    const printContent = document.createElement('div');

    printContent.style.fontFamily = 'Arial, sans-serif';
    printContent.style.fontSize = '12pt';
    printContent.style.padding = '20px';

    let html = `
        <h2 style="text-align:center;">
            Data Alat Praktikum
        </h2>
        <table border="1" cellspacing="0" cellpadding="4" 
               style="border-collapse:collapse; width:100%;">
        <thead>
            <tr style="border:1px solid #000;">
                <th>No</th>
                <th>ID Alat</th>
                <th>Nama Alat</th>
            </tr>
        </thead>
        <tbody>
    `;

    alat.forEach((item, index) => {
        html += `
            <tr style="border:1px solid #000;">
                <td style="text-align:center;">
                    ${index + 1}
                </td>
                <td>${item.id}</td>
                <td>${item.nama_alat}</td>
            </tr>
        `;
    });
    html += `
        </tbody>
        </table>
    `;

    printContent.innerHTML = html;

    const printWindow = window.open('', '', 'width=900,height=700');

    printWindow.document.write(`
        <html>
        <head>
            <title>Data Alat Praktikum</title>
        </head>
        <body>
            ${printContent.innerHTML}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

const excelBtn = document.getElementById("excelBtn");
const printBtn = document.getElementById("printBtn");

if (excelBtn) {
    excelBtn.addEventListener('click', exportExcel);
}

if (printBtn) {
    printBtn.addEventListener('click', printTable);
}

function openHapusModal(id, nama_alat) {
    // tampilkan text di modal
    document.getElementById('popupText').innerText = id + ' - ' + nama_alat;

    // tombol konfirmasi
    const btnConfirm = document.getElementById("btnHapusConfirm");
    
    // saat klik "Ya, Hapus"
    btnConfirm.onclick = function () {
        document.getElementById('formHapus' + id).submit();
    };

    // buka modal
    const modal = new bootstrap.Modal(
        document.getElementById('hapusModal'),
    );
    modal.show();
}

document.addEventListener("DOMContentLoaded", function () {

    const check = document.getElementById("check");
    const dlt = document.getElementById("delete");
    const tampil = document.getElementById("tampil");
    const kolomCheck = document.getElementById("kolomCheck");
    const ket = document.getElementById("ket");

    // toggle checkbox tampil
    if (check) {
        check.addEventListener("change", function () {
            const semuaKolom = document.querySelectorAll(".kolom-item");

            if (check.checked) {
                dlt.classList.remove("d-none");
                kolomCheck.classList.remove("d-none");
                ket.classList.add("d-none");
                // ubah ukuran checkbox
                check.classList.add("big-check");
                semuaKolom.forEach(el => {
                    el.classList.remove("d-none");
                });
            } else {
                dlt.classList.add("d-none");
                kolomCheck.classList.add("d-none");
                ket.classList.remove("d-none");
                // kembalikan ukuran
                check.classList.remove("big-check");
                semuaKolom.forEach(el => {
                    el.classList.add("d-none");
                });

                document.querySelectorAll(".muncul").forEach(cb => {
                    cb.checked = false;
                });

                tampil.checked = false;
            }
        });
    }

    // pilih semua
    if (tampil) {
        tampil.addEventListener("change", function () {
            const semuaCheckbox = document.querySelectorAll(".muncul");

            semuaCheckbox.forEach(cb => {
                cb.checked = tampil.checked;
            });
        });
    }

    // delete multiple
    if (dlt) {
        dlt.addEventListener("click", function () {
            const checked = document.querySelectorAll(".muncul:checked");
            let ids = [];

            checked.forEach(cb => {
                ids.push(cb.value);
            });
            console.log(ids);

            if (ids.length === 0) {
                alert("Pilih data terlebih dahulu!");
                return;
            }

            if (!confirm("Yakin ingin menghapus data terpilih?")) {
                return;
            }

            fetch("/history/delete-multiple", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    ids: ids
                })

            })
            .then(response => response.json())

            .then(data => {
                console.log(data);
                if (data.success) {
                    alert("Data berhasil dihapus");
                    location.reload();
                } else {
                    alert("Gagal menghapus data");
                }

            })

            .catch(error => {
                console.error(error);
                alert("Terjadi kesalahan");
            });
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    // menampilkan qr-code
    let canvas = document.getElementById("canvas");

    function generateQR() {
        let qrSize = window.innerWidth <= 560 ? 300 : 400;

        QRCode.toCanvas(canvas, qrData, { width: qrSize, margin: 1 }, function (error) {
            if (error) console.error(error);
            else console.log("QR code berhasil dibuat!");
        });
    }

    generateQR();
});

// download qr-code
function downloadQR() {
    const text = qrData.trim();
    if (text === "") {
        alert("Silakan buat QR Code terlebih dahulu!");
        return;
    }

    // Buat canvas baru dengan ukuran 500x500
    const tempCanvas = document.createElement("canvas");
    tempCanvas.width = 500;
    tempCanvas.height = 500;

    // Buat QR di canvas baru (ukuran 500)
    QRCode.toCanvas(tempCanvas, text, { width: 500, margin: 1 }, function (error) {
    if (error) {
        console.error(error);
        alert("Gagal membuat QR Code untuk diunduh!");
        return;
    }

    // Ambil gambar dari canvas dalam format PNG
    const dataURL = tempCanvas.toDataURL("image/png");

    // Buat elemen <a> sementara untuk mengunduh file
    const link = document.createElement("a");

    // Nama file otomatis berdasarkan teks yang dimasukkan (disanitasi)
    let filename = text.replace(/[^a-z0-9]/gi, "_").substring(0, 20) || "qrcode";
    link.download = filename + ".png";

    link.href = dataURL;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    console.log("QR code berhasil diunduh!");
    });  
}

function formatTanggal(tanggal) {
    if (!tanggal) return '-';

    const d = new Date(tanggal);

    const pad = (n) => String(n).padStart(2, '0');

    return `${pad(d.getDate())}-${pad(d.getMonth() + 1)}-${d.getFullYear()} ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
}

//Download Excel
function exportHistoryExcel() {

    const rows = [
        ['No', 'ID Alat', 'Nama Alat', 'Nama Peminjam', 'Mata Kuliah', 'Waktu Peminjaman', 'Waktu Pengembalian', 'Keterlambatam'],
        ...riwayat.map((item, index) => [
            index + 1,
            item.alat.id,
            item.alat.nama_alat,
            item.pinjam.nama_peminjam,
            item.pinjam.mata_kuliah,
            formatTanggal(item.pinjam.waktu_peminjaman),
            formatTanggal(item.waktu_pengembalian),
            item.keterlambatan
        ])
    ];

    let html = `<table><tbody>`;

    rows.forEach(row => {
        html += "<tr>";
        row.forEach(cell => {
            html += `<td>${cell}</td>`;
        });
        html += "</tr>";
    });

    html += `</tbody></table>`;

    let uri = 'data:application/vnd.ms-excel;base64,';
    let template = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" 
              xmlns:x="urn:schemas-microsoft-com:office:excel" 
              xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <!--[if gte mso 9]>
            <xml>
                <x:ExcelWorkbook>
                    <x:ExcelWorksheets>
                        <x:ExcelWorksheet>
                            <x:Name>Sheet1</x:Name>
                            <x:WorksheetOptions>
                                <x:DisplayGridlines/>
                            </x:WorksheetOptions>
                        </x:ExcelWorksheet>
                    </x:ExcelWorksheets>
                </x:ExcelWorkbook>
            </xml>
            <![endif]-->
            <style>
                h2 {
                    text-align:center;
                }
                table {
                    border-collapse: collapse; 
                    width: 100%;
                }
                th,td{
                    border:1px solid #000000;
                }
            </style>
        </head>
        <body>
            <h2>Riwayat Peminjaman & Pengembalian Alat Praktikum</h2>
            ${html}
        </body>
        </html>
    `;

    function base64(s) {
        return window.btoa(unescape(encodeURIComponent(s)));
    }

    const link = document.createElement("a");

    link.href = uri + base64(template);
    link.download = "riwayat_peminjaman.xls";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

//Download PDF
function printHistoryTable() {

    const printContent = document.createElement('div');

    printContent.style.fontFamily = 'Arial, sans-serif';
    printContent.style.fontSize = '12pt';
    printContent.style.padding = '20px';

    let html = `
        <h2 style="text-align:center; margin-bottom:20px;">
            Riwayat Peminjaman & Pengembalian Alat Praktikum
        </h2>
        <table border="1" cellspacing="0" cellpadding="4" 
               style="border-collapse:collapse; width:100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Alat</th>
                <th>Nama Alat</th>
                <th>Nama Peminjam</th>
                <th>Mata Kuliah</th>
                <th>Waktu Peminjaman</th>
                <th>Waktu Pengembalian</th>
                <th>Keterlambatan</th>
            </tr>
        </thead>
        <tbody>
    `;

    riwayat.forEach((item, index) => {
        html += `
            <tr>
                <td style="text-align:center;">
                    ${index + 1}
                </td>
                <td>${item.alat.id}</td>
                <td>${item.alat.nama_alat}</td>
                <td>${item.pinjam.nama_peminjam}</td>
                <td>${item.pinjam.mata_kuliah}</td>
                <td>${formatTanggal(item.pinjam.waktu_peminjaman)}</td>
                <td>${formatTanggal(item.waktu_pengembalian)}</td>
                <td>${item.keterlambatan}</td>
            </tr>
        `;
    });
    html += `
        </tbody>
        </table>
    `;

    printContent.innerHTML = html;

    const printWindow = window.open('', '', 'width=900,height=700');

    printWindow.document.write(`
        <html>
        <head>
            <style>
                th,td{
                    border:1px solid #000;
                }
            </style>
        </head>
        <body>
            ${printContent.innerHTML}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

const excelHistory = document.getElementById("excelHistory");
const printHistory = document.getElementById("printHistory");

if (excelHistory) {
    excelHistory.addEventListener('click', exportHistoryExcel);
}

if (printHistory) {
    printHistory.addEventListener('click', printHistoryTable);
}

setInterval(() => {

    $("#table-status").load(
        "/status_alat/reload?" + window.location.search.substring(1)
    );

}, 5000); // refresh tiap 3 detik