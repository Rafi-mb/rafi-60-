<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nama_siswa',
        'username',
        'password',
        'kelas'
    ];

    protected $hidden = [
        'password'
    ];

    public function Transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_siswa');
    }
}
