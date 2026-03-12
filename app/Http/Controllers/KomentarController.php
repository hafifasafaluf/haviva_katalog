<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Komentar;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        Komentar::create([
            'id_produk' => $request->id_produk,
            'id_user' => auth::user()->id_user,
            'komentar' => $request->komentar,
            'tanggal' => now()->format('Y-m-d')
        ]);

        return back();
    }
}
