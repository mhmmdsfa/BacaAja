<?php
namespace App\Http\Controllers;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        if(Auth::user()->role == 'peminjam') {
            $peminjaman = Peminjaman::where('user_id', Auth::user()->id)->with('buku')->get();
        } else {
            $peminjaman = Peminjaman::with(['buku', 'user'])->get(); // Admin/Petugas lihat semua
        }
        $buku = Buku::all();
        return view('peminjaman.index', compact('peminjaman', 'buku'));
    }

    public function store(Request $request)
    {
        Peminjaman::create([
            'user_id' => Auth::user()->id,
            'buku_id' => $request->buku_id,
            'TanggalPeminjaman' => now(),
            'TanggalPengembalian' => now()->addDays(7),
            'StatusPeminjaman' => 'dipinjam'
        ]);
        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dipinjam');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['StatusPeminjaman' => 'dikembalikan']);
        return redirect()->route('peminjaman.index')->with('success', 'Buku dikembalikan');
    }
}