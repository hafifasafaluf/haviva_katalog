@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Welcome, {{ Auth::user()->name }}!</h1>
    <p>Manage your products and content from this dashboard</p>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Katalog Produk</h5>
                    <p class="text-muted">Daftar produk yang tersedia:</p>
                    @if(isset($produk) && count($produk) > 0)
                        <div class="row">
                            @foreach($produk as $item)
                            <div class="col-md-3 mb-4">
                                <div class="card shadow-sm" style="border-radius:16px;">
                                    @if($item->foto && file_exists(public_path('storage/'.$item->foto)))
                                        <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top" alt="Foto Produk" style="height:160px; object-fit:cover; border-radius:16px 16px 0 0;">
                                    @else
                                        <div style="height:160px; display:flex; align-items:center; justify-content:center; background:#eee; border-radius:16px 16px 0 0;">
                                            <span class="text-muted">Gambar tidak tersedia</span>
                                        </div>
                                    @endif
                                    <div class="card-body text-center">
                                        <h5 style="font-weight:600; color:#43c6ac;">{{ $item->nama_produk }}</h5>
                                        <p style="color:#555;">{{ $item->deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info text-center">Belum ada produk yang ditampilkan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>


   

    <div class="card mb-4">
        <div class="card-header text-danger">Logout</div>
        <div class="card-body">
            <p>Klik tombol di bawah untuk logout dari akun Anda. Anda akan diminta untuk login kembali saat mengakses aplikasi.</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-block">Logout Sekarang</button>
            </form>
            <small class="text-muted">Pastikan Anda telah menyimpan semua pekerjaan sebelum logout.</small>
        </div>
    </div>
</div>
@endsection
