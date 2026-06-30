@extends('layout.body')
@section('body')    
<main class="content px-3 py-2 pt-5">
    <div class="container">
        <div class="card card-form illustration">
            <div class="row p-3 m-1">
                <h2 class="text-center pt-2 pb-3"><i class="bi bi-plus-circle-dotted pe-2 position-relative" style="top: 1px;"></i>Tambah Alat Praktikum</h2>
                <form action='{{ url('alatpraktikum') }}' method='post'>
                    @csrf
                    <div class="mb-3">
                        <label for="id_alat" class="form-label fs-6">ID Alat</label>
                        <input type="text" class="form-control" id="id_alat" name="id_alat" value="{{ Session::get('id_alat') }}" placeholder="Masukkan ID Alat">
                    </div>
                    <div class="mb-3">
                        <label for="nama_alat" class="form-label fs-6">Nama Alat</label>
                        <input type="text" class="form-control" id="nama_alat" name="nama_alat" value="{{ Session::get('nama_alat') }}" placeholder="Masukkan Nama Alat">
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 mb-3 col-12 col-md-5 col-lg-3 fs-5 p-2 text-white"><i class="bi bi-patch-plus-fill pe-2"></i>Tambah</button>
                </form>
            </div>
        </div>
    </div>
</main>    
@endsection