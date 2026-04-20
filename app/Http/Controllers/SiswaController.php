<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {

    $id = Auth::guard('siswa')->id();

    $totalPinjaman = Transaksi::where('id_siswa', $id)
        ->whereIn('status', ['pending', 'dipinjam'])
        ->count();

    $totalDikembalikan = Transaksi::where('id_siswa', $id)
        ->where('status', 'dikembalikan')
        ->count();

    // Riwayat 5 terakhir
    $riwayatPinjaman = Transaksi::where('id_siswa', $id)
        ->with('buku')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();

    $rekomendasiBuku = Buku::where('stok', '>', 0)
        ->inRandomOrder()
        ->take(4)
        ->get();

    return view('siswa.dashboard', compact('totalPinjaman', 'totalDikembalikan', 'riwayatPinjaman','rekomendasiBuku'));
    }

    public function bukuIndex(Request $request)
    {
        $query =Buku::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('pengarang', 'like', '%' . $request->search . '%');
            });
        }

        $buku = $query->where('stok', '>', 0)
        ->paginate(10)
        ->withQueryString();
        return view('siswa.buku.index', compact('buku'));
    }

    public function pinjamBuku($id)
    {
        $buku =Buku::findOrFail($id);
        $siswaId = Auth::guard('siswa')->id();

        if($buku->stok <= 0){
            return back()->with('error', 'Stok buku habis');
        }

        $sudahPinjam = Transaksi::where('id_siswa', $siswaId)
        ->where('id_buku', $id)
        ->whereIn('status', ['pending', 'dipinjam'])
        ->exists();

        if($sudahPinjam){
            return back()->with('error', 'Anda sudah memimjam/mengajukan buku ini');
        }

        $pinjamanAktif = Transaksi::where('id_siswa', $siswaId)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->count();

        if ($pinjamanAktif >= 3) {
            return back()->with('error', 'Batas maksimal 3 buku');
        }

        Transaksi::create([
            'id_siswa' => $siswaId,
            'id_buku' => $id,
            'tgl_pinjam' => now(),
            'status' => 'pending'
        ]);

        return redirect()->route('siswa.riwayat')->with('success', 'Permintaan pinjam dikirim, tunggu verifikasi admin');
    }

    public function riwayatPinjaman()
    {
        $transaksi = Transaksi::where('id_siswa', Auth::guard('siswa')->id())
            ->with('buku')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.transaksi.riwayat', compact('transaksi'));
    }
}
