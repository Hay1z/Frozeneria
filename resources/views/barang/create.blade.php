@extends('layouts.app')
@section('content')
    <h2 class="mb-4">Tambah Barang Baru</h2>
    @if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif
    <form action="/barang" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-select">
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Stok Minimum</label>
                <input type="number" name="stok_minimum" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Berat / Ukuran</label>
                <input type="text" name="berat" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Lokasi Simpan</label>
                <input type="text" name="lokasi_simpan" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label>Foto Barang</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control"></textarea>
            </div>
        </div>
        <button class="btn btn-success">
            Simpan Barang
        </button>
        <a href="/" class="btn btn-secondary">
            Kembali
        </a>
    </form>
@endsection
