@extends('layouts.auth')

@section('content')
<div class="text-center mb-4">
    <h2 style="font-weight: bold; color: #4e54c8; letter-spacing:1px;">Katalog Produk</h2>
    <h4 style="color: #8f94fb; font-weight:500;">Registrasi Akun Baru</h4>
</div>
<form method="POST" action="/register" style="background: linear-gradient(135deg, #f8fafc 60%, #e0e7ff 100%); padding: 24px; border-radius: 12px; box-shadow: 0 4px 24px rgba(76,110,245,0.08);">
    @csrf
    <div class="mb-3">
        <label class="form-label" style="color: #4e54c8; font-weight:500;">Nama</label>
        <input type="text" name="name" class="form-control" style="border-color: #8f94fb;" placeholder="Masukkan nama" required>
        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" style="color: #4e54c8; font-weight:500;">Email</label>
        <input type="email" name="email" class="form-control" style="border-color: #8f94fb;" placeholder="Masukkan email" required>
        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" style="color: #4e54c8; font-weight:500;">Password</label>
        <input type="password" name="password" class="form-control" style="border-color: #8f94fb;" placeholder="Masukkan password" required>
        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
    <button class="btn w-100 py-2 mt-2" style="background: linear-gradient(90deg, #4e54c8, #8f94fb); color: white; font-weight: bold; font-size: 1.1em; border: none; border-radius:6px; box-shadow:0 2px 8px rgba(76,110,245,0.15);">Daftar</button>
    <div class="text-center mt-3">
        <a href="/login" style="color: #4e54c8; font-weight:500;">Sudah punya akun? Login</a>
    </div>
</form>
@endsection
