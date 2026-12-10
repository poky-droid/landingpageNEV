<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    /** Jabatan dengan urutan ini = kepala departemen (tampil "Head of {nama departemen}"). */
    public const URUTAN_KOORDINATOR = 10;

    protected $table = 'jabatan';
    public $timestamps = false;

    protected $fillable = ['nama_jabatan', 'urutan', 'is_bph', 'deskripsi'];

    protected function casts(): array
    {
        return ['is_bph' => 'boolean'];
    }

    public function anggota()
    {
        return $this->hasMany(Anggota::class);
    }
}
