<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalSiswa = Siswa::count();

        // pending + dipinjam dianggap aktif
        $transaksiAktif = Transaksi::whereIn('status', ['pending', 'dipinjam'])->count();

        return view('admin.dashboard', compact('totalBuku', 'totalSiswa', 'transaksiAktif'));
    }

    public function bukuIndex()
    {
        $buku =Buku ::all();
        return view('admin.buku.index', compact ('buku'));
    }

    public function bukuCreate()
    {
        return view('admin.buku.create');
    }

    public function bukuStore(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $namaCover = null;

        if ($request->hasFile('cover')) {
            $namaCover = time() . '_' . str_replace(' ', '_', $request->judul) . '.' . $request->cover->extension();
            $request->cover->move(public_path('cover_buku'), $namaCover);
        }

        Buku::create([
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'cover' => $namaCover,
        ]);

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function bukuUpdate(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $data = $request->only(['judul','pengarang','penerbit','tahun_terbit','stok']);

        if($request->hasFile('cover')){
            if($buku->cover && file_exists(public_path('cover_buku/' . $buku->cover))){
                unlink(public_path('cover_buku/' . $buku->cover));
            }
            $namaCover = time() . '_' . str_replace(' ', '_', $request->judul) . '.'. $request->cover->extension();
            $request->cover->move(public_path('cover_buku'), $namaCover);

            $data['cover'] = $namaCover;
        }
        $buku->update($data);
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function bukuDestroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && file_exists(public_path('cover_buku/' . $buku->cover))) {
            unlink(public_path('cover_buku/' . $buku->cover));
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }

    public function siswaIndex()
    {
        $siswa = Siswa::all();
        return view('admin.siswa.index', compact ('siswa'));
    }

    public function siswaCreate()
    {
        return view('admin.siswa.create');
    }
    public function siswaStore(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'username' => 'required|unique:siswa',
            'kelas' => 'required',
            'password' => 'required|min:6'
        ]);

        Siswa::create([
            'nama_siswa' => $request->nama_siswa,
            'username' => $request->username,
            'kelas' => $request->kelas,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function siswaEdit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    public function siswaUpdate(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $data = $request->only(['nama_siswa','username','kelas']);

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function siswaDestroy($id)
    {
        $aktif = Transaksi::where('id_siswa', $id)
            ->where('status', 'dipinjam')
            ->count();

        if ($aktif > 0) {
            return back()->with('error', 'Siswa masih punya pinjaman aktif');
        }

        Siswa::findOrFail($id)->delete();

        return back()->with('success', 'Siswa berhasil dihapus');
    }
    public function transaksiIndex()
    {
        $transaksi = Transaksi::with('siswa','buku')->get();
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function transaksiCreate()
    {
        $siswa = Siswa::all();
        $buku = Buku::where('stok','>',0)->get();
        return view('admin.transaksi.create', compact('siswa','buku'));
    }

    public function transaksiStore(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_buku' => 'required',
            'tgl_pinjam' => 'required|date'
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        if ($buku->stok <= 0) {
            return back()->with('error','Stok habis');
        }

        // anti duplicate pending/dipinjam
        $exists = Transaksi::where('id_siswa',$request->id_siswa)
            ->where('id_buku',$request->id_buku)
            ->whereIn('status',['pending','dipinjam'])
            ->exists();

        if ($exists) {
            return back()->with('error','Buku sudah diajukan/dipinjam');
        }

        Transaksi::create([
            'id_siswa' => $request->id_siswa,
            'id_buku' => $request->id_buku,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status' => 'pending'
        ]);

        return back()->with('success','Berhasil, menunggu verifikasi admin');
    }

    public function transaksiApprove($id)
    {
        $t = Transaksi::with('buku')->findOrFail($id);

        if ($t->status !== 'pending') {
            return back()->with('error','Sudah diproses');
        }

        if ($t->buku->stok <= 0) {
            return back()->with('error','Stok habis');
        }

        $t->update([
            'status' => 'dipinjam'
        ]);

        $t->buku->decrement('stok');

        return back()->with('success','Disetujui dan dipinjam');
    }

    public function transaksiReject($id)
    {
        $t = Transaksi::findOrFail($id);

        $t->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success','Ditolak');
    }

    public function transaksiKembali($id)
    {
        $t = Transaksi::with('buku')->findOrFail($id);

        $t->update([
            'tgl_kembali' => now(),
            'status' => 'dikembalikan'
        ]);

        $t->buku->increment('stok');

        return back()->with('success','Buku dikembalikan');
    }
}
