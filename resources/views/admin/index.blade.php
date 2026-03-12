@extends('layouts.app')

@section('content')

<h2>Dashboard Admin</h2>

<a href="/produk/create" class="btn btn-success mb-3">Tambah Produk Baru</a>

<table class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Produk</th>
<th>Foto</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($produks as $p)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $p->nama_produk }}</td>

<td>

<img src="{{ asset('storage/'.$p->foto) }}" width="80">

</td>

<td>

<a href="/produk/{{ $p->id_produk }}/edit" class="btn btn-warning btn-sm">Edit</a>

<form action="/admin/produk/{{ $p->id_produk }}" method="POST" style="display:inline;">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>

</form>

</td>

</tr>

@endforeach
</tbody>

</table>

@endsection