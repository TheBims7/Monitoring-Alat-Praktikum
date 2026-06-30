<div class="alat mt-4 rounded overflow-hidden">
    <div class="table-responsive">
        <table class="table table-secondary table-striped mb-0 pl-2">
            <thead class="tabel table-dark">
                <tr>
                    <th class="id col-md-1">No</th>
                    <th class="col-md-2">ID Alat</th>
                    <th class="col-md-3">Nama Alat</th>
                    <th class="col-md-2">Status Alat</th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                <?php  $i = method_exists($data, 'firstItem') ? $data->firstItem() : 1; ?>
                @foreach ($data as $item)
                <tr>
                    <td class="id">{{ $i }}</td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama_alat }}</td>
                    <td>
                        <div class="status {{ $item->status == 'Dipinjam' ? 'dipinjam' : 'tersedia' }}">
                            {{ $item->status }}
                        </div>
                    </td>
                </tr>
                <?php $i++ ?>
                @endforeach
            </tbody>
        </table>
    </div>
</div>