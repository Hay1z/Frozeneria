@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Kategori</h2>
        <a href="/kategori/create" class="btn btn-success">
            + Tambah Kategori
        </a>
    </div>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Kategori</th>
                <th>Jumlah Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $item)
                <tr>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->barang_count }}</td>
                    <td>
                        <a href="/kategori/{{ $item->id }}/edit" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#hapusKategori{{ $item->id }}">
                            Hapus
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@foreach ($kategori as $item)
    <div class="modal fade" id="hapusKategori{{ $item->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Hapus Kategori?
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    Kategori
                    <strong>{{ $item->nama_kategori }}</strong>
                    akan dihapus secara permanen.

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <form action="/kategori/{{ $item->id }}" method="POST">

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
@endforeach
