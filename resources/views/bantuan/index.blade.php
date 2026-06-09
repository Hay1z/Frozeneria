@extends('layouts.app')
@section('content')
    <h2 class="mb-4">
        Panduan Penggunaan Sistem
    </h2>
    <div class="card mb-3">
        <div class="card-body">
            <h5>Cara Menambah Barang</h5>
            <ol>
                <li>Klik Tambah Barang.</li>
                <li>Isi seluruh data barang.</li>
                <li>Pilih kategori.</li>
                <li>Upload foto barang.</li>
                <li>Klik Simpan Barang.</li>
            </ol>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <h5>Cara Mengubah Barang</h5>
            <ol>
                <li>Buka Dashboard.</li>
                <li>Klik tombol Edit.</li>
                <li>Ubah data yang diperlukan.</li>
                <li>Klik Update Barang.</li>
            </ol>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <h5>Cara Menghapus Barang</h5>
            <ol>
                <li>Klik tombol Hapus.</li>
                <li>Pilih Ya, Hapus.</li>
            </ol>
        </div>
    </div>
    <hr>
    <h4>Data Peserta</h4>
    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <td>Ahmad Bintang Hayiz Ridho</td>
        </tr>
        <tr>
            <th>NIM</th>
            <td>2331740009</td>
        </tr>
        <tr>
            <th>Kelas</th>
            <td>3B</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>Jalan Batanghari No.09 Jogotrunan Lumajang</td>
        </tr>
        <tr>
            <th>No Telepon</th>
            <td>081949400654</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>hayizbintang@gmail.com</td>
        </tr>
    </table>
@endsection
