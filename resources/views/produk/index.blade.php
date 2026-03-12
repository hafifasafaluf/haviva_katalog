@extends('layouts.app')

@section('content')
<div class="produk-header text-center mb-4">
    <h2 style="font-weight:bold; font-size:2.2em; letter-spacing:1px;">Katalog Produk</h2>
    <p style="color:#222; font-size:1.1em;">Temukan produk terbaik dan komentar dari pengguna lain!</p>
</div>
@if(auth()->check() && auth()->user()->role === 'admin')
    <a href="/produk/create" class="btn btn-success mb-3">Tambah Produk</a>
@endif
@if($produks->count() == 0)
    <div class="alert alert-info text-center">Belum ada produk yang tersedia.</div>
@endif
<div class="row">
    @foreach($produks as $p)
    <div class="col-md-4">
        <div class="card mb-4 shadow-sm" style="border-radius:16px;">
            @if($p->foto && file_exists(public_path('storage/'.$p->foto)))
                <img src="{{ asset('storage/'.$p->foto) }}" class="card-img-top" alt="{{ $p->nama_produk }}" style="height:220px; object-fit:cover; border-radius:16px 16px 0 0;">
            @else
                <div style="height:220px; display:flex; align-items:center; justify-content:center; background:#eee; border-radius:16px 16px 0 0;">
                    <span class="text-muted">Gambar tidak tersedia</span>
                </div>
            @endif
            <div class="card-body">
                <h5 style="font-weight:600; color:#43c6ac;">{{ $p->nama_produk }}</h5>
                <p style="color:#555;">{{ $p->deskripsi }}</p>
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="mb-2">
                        <a href="/produk/{{ $p->id_produk }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="/produk/{{ $p->id_produk }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </div>
                @endif
                <hr>
                <h6>Komentar</h6>
                @if($p->komentar && count($p->komentar) > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($p->komentar as $k)
                            <li class="list-group-item">
                                <strong>{{ $k->user->name ?? 'Anonim' }}:</strong> {{ $k->isi_komentar }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <span class="text-muted">Belum ada komentar.</span>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection