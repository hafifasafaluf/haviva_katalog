@extends('layouts.app')

@section('content')

<h2>Tambah Produk</h2>

<form action="/produk" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Foto Produk</label>
        <input type="file" name="foto" class="form-control">

    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection