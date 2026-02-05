<?php

namespace App\Models;

// use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'Kelas';

    protected $fillable = [
        'nama_kelas',
        'jurusan',
    ];

    public function siswa()
    {
        return $this->hashMany(Siswa::class, 'id_kelas');
    }
}
