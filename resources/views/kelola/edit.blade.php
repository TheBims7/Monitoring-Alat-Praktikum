@extends('layout.body')
@section('body')
<main class="content px-3 py-2 pt-5">
    <div class="container">
        <div class="card card-form illustration">
            <div class="row p-3 m-1">
                <h2 class="text-center pt-2 pb-3"><i class="bi bi-pencil-square pe-3 position-relative" style="top: 1px;"></i>Edit Alat Praktikum</h2>
                <form action='{{ url('alatpraktikum/'.$data->id) }}' method='post'>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="id_alat" class="form-label fs-6">ID Alat</label>
                        <div class="border border-primary border-2 rounded p-2 ps-3 fs-6 bg-light">
                            {{ $data->id }}
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nama_alat" class="form-label fs-6">Nama Alat</label>
                        <input type="text" class="form-control ps-3" id="nama_alat" name="nama_alat" value="{{ $data->nama_alat }}">
                    </div>
                    <button type="submit" class="btn btn-warning text-dark mt-3 mb-3 col-12 col-md-5 col-lg-3 fs-5 p-2 text-light"><i class="bi bi-arrow-repeat pe-2"></i></i>Update</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection