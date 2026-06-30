<?php

namespace App\Http\Controllers;

use App\Models\Alatpraktikum;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class alatpraktikumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $alat = $request->alat;
        $perPage = $request->perPage ?? 5;
        $query = Alatpraktikum::query();

        if(strlen($alat)){
            $query->where('id','like',"%$alat%")
                  ->orWhere('nama_alat','like',"%$alat%");
        }

        $query->orderBy('id', 'asc');
        
        if ($perPage == 'all') {
            $data = $query->get();
        } else {
            $data = $query->paginate($perPage);
        }

        return view('kelola.kelola_alat')->with('data', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelola.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Session::flash('id_alat', $request->id_alat);
        Session::flash('nama_alat', $request->nama_alat);
        
        $request->validate([
            'id_alat' => 'required|unique:alatpraktikum,id',
            'nama_alat' => 'required',
        ],[
            'id_alat.required' => 'ID alat wajib diisi',
            'id_alat.unique' => 'ID alat yang diisikan sudah terdaftar dalam database',
            'nama_alat.required' => 'Nama alat wajib diisi',
        ]);
        $data = [
            'id' => $request->id_alat,
            'nama_alat' => $request->nama_alat,
            'stok' => 1,
            'status' => 'Tersedia'
        ];

        Alatpraktikum::create($data);
        return redirect()->to('alatpraktikum')->with('success', 'Alat berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Alatpraktikum::findOrFail($id);
        return view('kelola.qr-code', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Alatpraktikum::query()->where('id', $id)->first();
        return view('kelola.edit')->with('data', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_alat' => 'required'
        ],[
            'nama_alat.required' => 'Nama wajib diisi'
        ]);
        $data = [
            'nama_alat' => $request->nama_alat,
        ];
        Alatpraktikum::query()->where('id', $id)->update($data);
        return redirect()->to('alatpraktikum')->with('success', 'Berhasil melakukan update data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Alatpraktikum::query()->where('id', $id)->delete();
        return redirect()->to('alatpraktikum')->with('success', 'Berhasil melakukan hapus data');
    }

    public function status(Request $request)
    {
        $alat = $request->alat;
        // Ambil value perPage
        $perPage = $request->perPage ?? 10;
        // Query dasar
        $query = Alatpraktikum::query();

        // Search
        if (!empty($alat)) {
            $query->where(function ($q) use ($alat) {
                $q->where('id', 'like', "%$alat%")
                ->orWhere('nama_alat', 'like', "%$alat%")
                ->orWhere('status', 'like', "%$alat%");
            });
        }

        // Urutkan data
        $query->orderBy('id', 'desc');

        // Jika pilih all
        if ($perPage == 'all') {
            $data = $query->get();
        } else {
            $data = $query->paginate($perPage)
                        ->appends($request->all());
        }
        return view('status_alat', compact('data'));
    }

    public function dashboard(Request $request)
    {
        $alat = $request->alat;
        $data = Alatpraktikum::select('nama_alat', DB::raw('SUM(stok) as total_stok'))->groupBy('nama_alat');

        // Total seluruh alat
        $totalAlat = Alatpraktikum::count();

        // Total alat tersedia
        $totalTersedia = Alatpraktikum::where('status', 'Tersedia')->count();

        // Total alat dipinjam
        $totalDipinjam = Alatpraktikum::where('status', 'Dipinjam')->count();

        $totalHistory = Pengembalian::count();

        if(strlen($alat)){
            $data->having('nama_alat', 'like', "%$alat%")
                 ->orHavingRaw('SUM(stok) like ?', ["%$alat%"]);
        }

        $data = $data->orderBy('nama_alat', 'desc')->get();

        return view('dashboard', compact('data', 'totalAlat', 'totalTersedia', 'totalDipinjam', 'totalHistory'));
    }

    public function reload(Request $request)
    {
        $alat = $request->alat;
        $perPage = $request->perPage ?? 10;

        $query = Alatpraktikum::query();

        if (!empty($alat)) {
            $query->where(function ($q) use ($alat) {
                $q->where('id', 'like', "%$alat%")
                ->orWhere('nama_alat', 'like', "%$alat%")
                ->orWhere('status', 'like', "%$alat%");
            });
        }

        $query->orderBy('id', 'desc');

        if ($perPage == 'all') {
            $data = $query->get();
        } else {
            $data = $query->paginate($perPage)
                        ->appends($request->all());
        }

        return view('partials.status_table', compact('data'));
    }
}
