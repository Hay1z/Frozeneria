@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Barang</h2>
        <a href="/barang/create" class="btn btn-success">
            + Tambah Barang
        </a>
    </div>
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Barang</h6>
                    <h3>{{ $totalBarang }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Kategori</h6>
                    <h3>{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6>Stok Menipis</h6>
                    <h3>{{ $stokMenipis }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6>Stok Habis</h6>
                    <h3>{{ $stokHabis }}</h3>
                </div>
            </div>
        </div>
    </div>
    <form method="GET" action="{{ url('/') }}">
        <div class="row mb-3">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Cari nama barang..."
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">
                        Semua Kategori
                    </option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-primary w-100">
                    Cari
                </button>
            </div>
        </div>
    </form>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga Jual</th>
                <th width="220">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $item)
                <tr>
                    <td>{{ $item->nama_barang }}</td>
                    <td>
                        {{ $item->kategori->nama_kategori }}
                    </td>
                    <td>

                        @if ($item->jumlah_stok == 0)
                            <span class="badge bg-danger">
                                Habis (0)
                            </span>
                        @elseif($item->jumlah_stok < 20)
                            <span class="badge bg-warning text-dark">
                                Menipis ({{ $item->jumlah_stok }})
                            </span>
                        @else
                            <span class="badge bg-success">
                                {{ $item->jumlah_stok }}
                            </span>
                        @endif

                    </td>
                    <td>{{ $item->satuan }}</td>
                    <td>
                        Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                    </td>
                    <td>
                        <a href="/barang/{{ $item->id }}" class="btn btn-info btn-sm">
                            Detail
                        </a>
                        <a href="/barang/{{ $item->id }}/edit" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#hapus{{ $item->id }}">

                            Hapus

                        </button>
                        <div class="modal fade" id="hapus{{ $item->id }}" tabindex="-1">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title">
                                            Konfirmasi Hapus
                                        </h5>

                                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        Apakah Anda yakin ingin menghapus
                                        <b>{{ $item->nama_barang }}</b>?

                                    </div>

                                    <div class="modal-footer">

                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                            Batal

                                        </button>

                                        <form action="/barang/{{ $item->id }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger">

                                                Ya, Hapus

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data barang
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $barang->links() }}
@endsection
