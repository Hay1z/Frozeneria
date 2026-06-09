@extends('layouts.app')
@section('content')
    <a href="/" class="btn btn-secondary mb-3">
        ← Kembali
    </a>
    <div class="card">
        <div class="card-header">
            <h3>Detail Barang</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    @if ($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}" class="img-fluid rounded">
                    @else
                        <div class="alert alert-secondary">
                            Tidak ada foto
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <tr>
                            <th>Nama Barang</th>
                            <td>{{ $barang->nama_barang }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $barang->kategori->nama_kategori }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Stok</th>
                            <td>{{ $barang->jumlah_stok }}</td>
                        </tr>
                        <tr>
                            <th>Stok Minimum</th>
                            <td>{{ $barang->stok_minimum }}</td>
                        </tr>
                        <tr>
                            <th>Satuan</th>
                            <td>{{ $barang->satuan }}</td>
                        </tr>

                        <tr>
                            <th>Harga Jual</th>
                            <td>
                                Rp {{ number_format($barang->harga_jual) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>
                                Rp {{ number_format($barang->harga_beli) }}
                            </td>
                        </tr>
                        <tr>
                            <th>Berat</th>
                            <td>{{ $barang->berat }}</td>
                        </tr>
                        <tr>
                            <th>Lokasi Simpan</th>
                            <td>{{ $barang->lokasi_simpan }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $barang->deskripsi }}</td>
                        </tr>
                    </table>
                    <a href="/barang/{{ $barang->id }}/edit" class="btn btn-warning">
                        Edit Barang
                    </a>

                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusBarang">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
<div class="modal fade" id="hapusBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Hapus Barang?
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Data
                <strong>{{ $barang->nama_barang }}</strong>
                akan dihapus secara permanen.

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>

                <form action="/barang/{{ $barang->id }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>
