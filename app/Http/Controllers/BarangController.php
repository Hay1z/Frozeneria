<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Barang::with('kategori');
        if (request('search')) {
            $query->where(
                'nama_barang',
                'like',
                '%' . request('search') . '%'
            );
        }
        if (request('kategori')) {
            $query->where(
                'kategori_id',
                request('kategori')
            );
        }
        $barang = $query->paginate(10);
        $kategori = Kategori::all();
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $stokMenipis = Barang::where('jumlah_stok', '<', 20)
            ->where('jumlah_stok', '>', 0)->count();
        $stokHabis = Barang::where(
            'jumlah_stok',
            0
        )->count();
        return view(
            'barang.index',
            compact(
                'barang',
                'kategori',
                'totalBarang',
                'totalKategori',
                'stokMenipis',
                'stokHabis'
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view(
            'barang.create',
            compact('kategori')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_barang' => 'required',
                'kategori_id' => 'required',
                'jumlah_stok' => 'required|numeric',
                'stok_minimum' => 'required|numeric',
                'harga_jual' => 'required|numeric',
                'harga_beli' => 'required|numeric',
                'lokasi_simpan' => 'required',
                'satuan' => 'required'
            ],
            [
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'kategori_id.required' => 'Kategori wajib dipilih.',
                'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
                'jumlah_stok.numeric' => 'Jumlah stok harus berupa angka.',
                'stok_minimum.required' => 'Stok minimum wajib diisi.',
                'stok_minimum.numeric' => 'Stok minimum harus berupa angka.',
                'harga_jual.required' => 'Harga jual wajib diisi.',
                'harga_jual.numeric' => 'Harga jual harus berupa angka.',
                'harga_beli.required' => 'Harga beli wajib diisi.',
                'harga_beli.numeric' => 'Harga beli harus berupa angka.',
                'lokasi_simpan.required' => 'Lokasi Simpan wajib diisi.',
                'satuan.required' => 'Satuan wajib diisi.'
            ]
        );

        $data = $request->all();

        if ($request->hasFile('foto')) {

            $data['foto'] = $request
                ->file('foto')
                ->store('barang', 'public');
        }

        Barang::create($data);

        return redirect('/')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barang = Barang::with('kategori')
            ->findOrFail($id);

        return view(
            'barang.show',
            compact('barang')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);

        $kategori = Kategori::all();

        return view(
            'barang.edit',
            compact(
                'barang',
                'kategori'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'nama_barang' => 'required',
                'kategori_id' => 'required',
                'jumlah_stok' => 'required|numeric',
                'stok_minimum' => 'required|numeric',
                'harga_jual' => 'required|numeric',
                'harga_beli' => 'required|numeric',
                'satuan' => 'required'
            ],
            [
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'kategori_id.required' => 'Kategori wajib dipilih.',
                'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
                'jumlah_stok.numeric' => 'Jumlah stok harus berupa angka.',
                'stok_minimum.required' => 'Stok minimum wajib diisi.',
                'stok_minimum.numeric' => 'Stok minimum harus berupa angka.',
                'harga_jual.required' => 'Harga jual wajib diisi.',
                'harga_jual.numeric' => 'Harga jual harus berupa angka.',
                'harga_beli.required' => 'Harga beli wajib diisi.',
                'harga_beli.numeric' => 'Harga beli harus berupa angka.',
                'satuan.required' => 'Satuan wajib diisi.'
            ]
        );

        $barang = Barang::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('foto')) {

            $data['foto'] = $request
                ->file('foto')
                ->store('barang', 'public');
        }

        $barang->update($data);

        return redirect('/')
            ->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Barang::destroy($id);

        return redirect('/')
            ->with(
                'success',
                'Barang berhasil dihapus'
            );
    }
}
