@extends('layouts.app')

@section('content')
<style>
    .produk-detail-card {
        border-radius: 18px;
        box-shadow: 0 4px 16px rgba(60,60,90,0.12);
        background: #fff;
        padding: 2rem;
        margin-top: 2rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    .produk-detail-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        background: #f7f7f7;
    }
    .produk-detail-title {
        font-weight: 800;
        font-size: 2em;
        color: #43c6ac;
        margin-bottom: 0.5rem;
    }
    .produk-detail-harga {
        font-size: 1.2em;
        color: #222;
        margin-bottom: 1rem;
    }
    .produk-detail-desc {
        color: #555;
        font-size: 1.1em;
        margin-bottom: 1.5rem;
    }
    .produk-detail-meta {
        color: #888;
        font-size: 0.95em;
    }
</style>
<div class="produk-detail-card">
    @if($produk->foto && file_exists(public_path('storage/'.$produk->foto)))
        <img src="{{ asset('storage/'.$produk->foto) }}" class="produk-detail-img" alt="Foto Produk">
    @else
        <div class="produk-detail-img d-flex align-items-center justify-content-center">
            <span class="text-muted">Gambar tidak tersedia</span>
        </div>
    @endif
    <div class="produk-detail-title">{{ $produk->nama_produk }}</div>
    <div class="produk-detail-harga">
        <span class="badge bg-info">Rp {{ $produk->harga ?? '-' }}</span>
    </div>
    <div class="produk-detail-desc">{{ $produk->deskripsi }}</div>
    <div class="produk-detail-meta">
        Tanggal Upload: {{ $produk->tanggal_upload ? date('d M Y', strtotime($produk->tanggal_upload)) : '-' }}
    </div>
</div>
@endsection
