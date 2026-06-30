@if (Session::has('success'))
    <script>
        alert("{{ Session::get('success') }}");
    </script>
@endif

@if ($errors->any())
    <script>
        let pesan = "";

        @foreach ($errors->all() as $item)
            pesan += "{{ $item }}\n";
        @endforeach

        alert(pesan);
    </script>
@endif

<script>
document.addEventListener("DOMContentLoaded", function () {

    // simpan alert aktif
    let alertAktif = [];

    setInterval(() => {
        fetch("/cek-terlambat")
        .then(response => response.json())
        .then(dataPeminjaman => {

            const sekarang = new Date();
            let alatTerlambat = [];

            dataPeminjaman.forEach(item => {
                const waktuPinjam = new Date(
                    item.waktu_peminjaman.replace(' ', 'T')
                );

                const selisih = sekarang - waktuPinjam;

                // 5 jam
                if (selisih >= 18000000) {
                    alatTerlambat.push(item);
                }
            });

            // ambil id terbaru
            const idSekarang = alatTerlambat.map(item => item.id_alat);

            // cek apakah berbeda dari sebelumnya
            const berubah =
                JSON.stringify(idSekarang.sort()) !==
                JSON.stringify(alertAktif.sort());

            // update data aktif
            alertAktif = idSekarang;

            // kalau kosong jangan tampil
            if (alatTerlambat.length === 0) {
                return;
            }

            // hanya tampil jika data berubah
            if (berubah) {

                let daftarAlat = '';

                alatTerlambat.forEach(item => {
                    daftarAlat += `
                        <div style="margin-bottom:8px; color:#dc3545;">
                            <b>${item.alat.id}</b> -
                            ${item.alat.nama_alat}
                        </div>
                    `;
                });

                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan Peminjaman!',
                    html: `
                        <div style="text-align:left">
                            ${daftarAlat}
                            <hr>
                            <b>Sudah melebihi batas 5 jam.</b>
                        </div>
                    `,
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn-text-dark'
                    }
                });
            }
        })
        .catch(error => {
            console.log(error);
        });
    }, 500);
});
</script>