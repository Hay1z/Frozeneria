@extends('layouts.app')
@section('content')
    <h2>Edit Barang</h2>
    @if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif
    <form action="/barang/{{ $barang->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="{{ $barang->nama_barang }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" value="{{ $barang->satuan }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-select">
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" class="form-control" value="{{ $barang->jumlah_stok }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" class="form-control" value="{{ $barang->stok_minimum }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control" value="{{ $barang->harga_jual }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control" value="{{ $barang->harga_beli }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Berat</label>
                <input type="text" name="berat" class="form-control" value="{{ $barang->berat }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Lokasi Simpan</label>
                <input type="text" name="lokasi_simpan" class="form-control" value="{{ $barang->lokasi_simpan }}">
            </div>
            <div class="col-md-12 mb-3">
                <label>Foto Baru</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4">{{ $barang->deskripsi }}</textarea>
            </div>
        </div>
        <button class="btn btn-primary">
            Update Barang
        </button>
        <a href="/" class="btn btn-secondary">
            Kembali
        </a>
    </form>
@endsection