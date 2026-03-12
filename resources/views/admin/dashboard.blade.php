@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">Welcome, {{ Auth::user()->name }}!</h4>
    <p class="text-muted">Manage your products and content from this dashboard</p>

    <div class="row">

        <!-- Katalog Produk -->
        <div class="col-md-7 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Katalog Produk</h5>
                    <p class="text-muted">View and manage all products</p>
                    <a href="/produk" class="btn btn-primary btn-sm">Lihat Produk</a>
                </div>
            </div>
        </div>

        <!-- Tambah Produk -->
        <div class="col-md-5 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Tambah Produk</h5>
                    <p class="text-muted">Add new product to catalog</p>
                    <a href="/produk/create" class="btn btn-success btn-sm">
                        + Tambah Produk
                    </a>
                </div>
            </div>
        </div>

    </div>


    <!-- Produk Terbaru -->
    <div class="card shadow-sm mt-3">
        <div class="card-header">
            Produk Terbaru
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($produk as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <img src="{{ asset('storage/'.$item->gambar) }}"
                            width="60">
                        </td>

                        <td>{{ $item->nama }}</td>

                        <td>
                            <span class="badge bg-info">
                                Rp {{ $item->harga }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success">
                                {{ $item->stok }}
                            </span>
                        </td>

                        <td>{{ $item->created_at->format('d M Y') }}</td>

                        <td>

                            <a href="/produk/edit/{{$item->id}}"
                            class="btn btn-sm btn-primary">
                            Edit
                            </a>

                            <a href="/produk/delete/{{$item->id}}"
                            class="btn btn-sm btn-danger">
                            Hapus
                            </a>

                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>


    <!-- Statistik -->
    <div class="row mt-3">

        <div class="col-md-3">
            <div class="card border-left-primary shadow-sm">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h4>{{ $totalProduk }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow-sm">
                <div class="card-body">
                    <h6>Total Users</h6>
                    <h4>{{ $totalUser }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning shadow-sm">
                <div class="card-body">
                    <h6>Comments</h6>
                    <h4>0</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow-sm">
                <div class="card-body">
                    <h6>Status Akun</h6>
                    <h5 class="text-success">Active</h5>
                </div>
            </div>
        </div>

    </div>


    <div class="row mt-4">

        <!-- Akun -->
        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-header">
                    Akun Saya
                </div>

                <div class="card-body">

                    <p><b>Nama :</b> {{ Auth::user()->name }}</p>
                    <p><b>Email :</b> {{ Auth::user()->email }}</p>

                </div>

            </div>

        </div>


        <!-- Logout -->
        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-header text-danger">
                    Logout
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Klik tombol di bawah untuk logout dari akun.
                    </p>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button class="btn btn-danger w-100">
                            Logout Sekarang
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection