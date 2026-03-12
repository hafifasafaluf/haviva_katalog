@extends('layouts.app')

@section('content')
<form method="POST" action="/produk/{{ $produk->id_produk }}" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm" style="max-width:500px;margin:auto;">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ $produk->deskripsi }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto Produk</label><br>
        <img src="{{ asset('storage/'.$produk->foto) }}" width="120" class="mb-2" style="border-radius:8px;">
        <input type="file" name="foto" class="form-control mt-2">
    </div>
    <button class="btn btn-primary w-100">Update Produk</button>
</form>
@endsection