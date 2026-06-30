<?php
// 1. ATUR TIMEZONE BIAR SAMA ANTARA PHP DAN JAM DI DAERAHMU (WIB)
date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "monitoring_alat";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    // 2. SINKRONKAN TIMEZONE MYSQL DENGAN PHP (+07:00 untuk WIB)
    $conn->query("SET time_zone = '+07:00'");
} catch (Exception $e) {
    die("Koneksi ke database gagal: " . $e->getMessage());
}

if (isset($_POST['uid_kartu'])) {
    $uid = $conn->real_escape_string($_POST['uid_kartu']);

    // cari data alat berdasarkan UID RFID
    $sql_alat = "SELECT * FROM alatpraktikum WHERE id = '$uid' LIMIT 1";
    $result_alat = $conn->query($sql_alat);

    if ($result_alat->num_rows > 0) {
        $alat = $result_alat->fetch_assoc();
        $id = $alat['id'];
        $nama_alat = $alat['nama_alat'];
        $stok = $alat['stok'];
        $status_alat = $alat['status'];

        // Mulai database transaksi
        $conn->begin_transaction();

        try {
            if ($stok == '1' && $status_alat == 'Tersedia') {
                // ==========================================
                // LOGIKA PROSES PEMINJAMAN
                // ==========================================
                
                // Insert data ke tabel peminjaman
                $sql_pinjam = "INSERT INTO peminjaman (id_alat, waktu_peminjaman) VALUES ('$id', NOW())";
                $conn->query($sql_pinjam);

                /// update alat dipinjam
                $sql_update_alat = "UPDATE alatpraktikum SET stok = '0', status = 'Dipinjam' WHERE id = '$id'";
                $conn->query($sql_update_alat);

                $conn->commit();
                echo "SUKSES: Alat [$nama_alat] berhasil dipinjam.";

            } else if ($stok == '0' && $status_alat == 'Dipinjam') {
                // ==========================================
                // LOGIKA PROSES PENGEMBALIAN 
                // ==========================================
                
                // Cari id_peminjaman terakhir untuk alat ini yang belum pernah dikembalikan
                $sql_pinjam = "SELECT p.id, p.waktu_peminjaman 
                                   FROM peminjaman p
                                   LEFT JOIN pengembalian k ON p.id = k.id_peminjaman
                                   WHERE p.id_alat = '$id' AND k.id_peminjaman IS NULL
                                   ORDER BY p.id DESC LIMIT 1";
                                   
                $result_pinjam = $conn->query($sql_pinjam);

                if ($result_pinjam->num_rows > 0) {
                    $pinjam = $result_pinjam->fetch_assoc();
                    $id_peminjaman = $pinjam['id'];
                    $waktu_pinjam = strtotime($pinjam['waktu_peminjaman']);
                    
                    // Hitung durasi keterlambatan (Batas maksimal: 5 Jam/18000 detik)
                    $waktu_sekarang = time();
                    $durasi_detik = $waktu_sekarang - $waktu_pinjam;
                    // batas 5 jam 
                    $batas = 18000;

                    $keterlambatan = "0 menit";
                    
                    if ($durasi_detik > $batas) { 
                        $telat_detik = $durasi_detik - $batas; 

                        $jam_telat = floor($telat_detik / 3600); 
                        
                        $menit_telat = floor(($telat_detik % 3600) / 60);

                        $keterlambatan = $jam_telat . " jam " . $menit_telat . " menit";
                    }

                    // Insert data ke tabel pengembalian
                    $sql_kembali = "INSERT INTO pengembalian (id_alat, id_peminjaman, waktu_pengembalian, keterlambatan) 
                                    VALUES ('$id', '$id_peminjaman', NOW(), '$keterlambatan')";
                    $conn->query($sql_kembali);

                    // update alat tersedia
                    $sql_update = "UPDATE alatpraktikum SET stok = '1', status = 'Tersedia' WHERE id = '$id'";
                    $conn->query($sql_update);

                    $conn->commit();
                    echo "SUKSES: Alat [$nama_alat] berhasil dikembalikan. Status: $keterlambatan";
                } else {
                    throw new Exception("Data peminjaman aktif tidak sinkron atau tidak ditemukan.");
                }

            } else {
                echo "INFO: Alat tidak tersedia.";
            }

        } catch (Exception $e) {
            $conn->rollback();
            echo "GAGAL TRANSAKSI: " . $e->getMessage();
        }

    } else {
        echo "RFID tidak terdaftar.";
    }
} else {
    echo "Tidak ada data yang dikirim oleh ESP32.";
}

$conn->close();
?>