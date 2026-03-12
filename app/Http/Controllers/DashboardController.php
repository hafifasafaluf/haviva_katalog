<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Constructor
     * supaya halaman dashboard hanya bisa diakses setelah login
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan halaman dashboard
     */
    public function index()
    {
        // ambil 5 produk terbaru
        $produk = Produk::latest()->take(5)->get();

        // total produk
        $totalProduk = Produk::count();

        // total user
        $totalUser = User::count();

        // total komentar (jika ada tabel komentar)
        $totalKomentar = 0;

        return view('dashboard', compact(
            'produk',
            'totalProduk',
            'totalUser',
            'totalKomentar'
        ));
    }
}