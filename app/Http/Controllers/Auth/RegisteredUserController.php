<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'username' => 'required|unique:siswa,username',
            'password' => 'required|min:6',
            'kelas' => ['required', 'string'],
        ]);

        Siswa::create([
            'nama_siswa' => $request->nama_siswa,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }
}