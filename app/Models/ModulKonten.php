<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class ModulKonten extends Model
{
    protected $table = 'modul_konten';
    public $timestamps = false;

    protected $fillable = ['modul_id', 'tipe', 'isi_text', 'bahasa', 'isi_file', 'urutan'];

    public function modul()
    {
        return $this->belongsTo(Modul::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        return Media::url($this->isi_file);
    }
}
