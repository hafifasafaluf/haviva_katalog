<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\User;
use App\Models\Komentar;

class AdminController extends Controller
{
    public function index()
    {
        $produks = \App\Models\Produk::with('komentar.user')->get();
        return view('admin.index', compact('produks'));
    }

    public function destroy($id_produk)
    {
        $produk = \App\Models\Produk::findOrFail($id_produk);
        $produk->delete();

        return redirect()->route('admin.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function dashboard()
    {
        $totalProduk = Produk::count();
        $totalUser = User::count();
        $totalKomentar = Komentar::count();

        $produkTerbaru = Produk::orderBy('created_at', 'desc')->take(5)->get();
        $userTerbaru = User::orderBy('created_at', 'desc')->take(5)->get();
        $komentarTerbaru = Komentar::with(['user', 'produk'])->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', [
            'totalProduk' => $totalProduk,
            'totalUser' => $totalUser,
            'totalKomentar' => $totalKomentar,
            'produkTerbaru' => $produkTerbaru,
            'userTerbaru' => $userTerbaru,
            'komentarTerbaru' => $komentarTerbaru,
        ]);
    }
}
