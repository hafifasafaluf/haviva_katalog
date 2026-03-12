<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('komentar.user')->get();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('produk.index')
                ->with('error', 'Hanya admin yang bisa menambah produk');
        }

        return view('produk.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('produk.index')
                ->with('error', 'Hanya admin yang bisa menambah produk');
        }

        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'required|image'
        ]);

        $foto = $request->file('foto')->store('produk', 'public');

        Produk::create([
            'id_user' => Auth::user()->id_user,
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'tanggal_upload' => now()
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id_produk)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('produk.index')
                ->with('error', 'Hanya admin yang bisa mengedit produk');
        }

        $produk = Produk::findOrFail($id_produk);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id_produk)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('produk.index')
                ->with('error', 'Hanya admin yang bisa mengedit produk');
        }

        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image'
        ]);

        $produk = Produk::findOrFail($id_produk);

        if ($request->hasFile('foto')) {

            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $foto = $request->file('foto')->store('produk', 'public');
            $produk->foto = $foto;
        }

        $produk->nama_produk = $request->nama_produk;
        $produk->deskripsi = $request->deskripsi;
        $produk->save();

        return redirect()->route('admin.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id_produk)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('produk.index')
                ->with('error', 'Hanya admin yang bisa menghapus produk');
        }

        $produk = Produk::findOrFail($id_produk);

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus');
    }
}