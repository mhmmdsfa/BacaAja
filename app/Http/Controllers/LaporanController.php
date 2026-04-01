<?php
namespace App\Http\Controllers;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])->get();
        return view('laporan.index', compact('peminjaman'));
    }

    public function cetak()
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])->get();
        return view('laporan.cetak', compact('peminjaman'));
    }
}