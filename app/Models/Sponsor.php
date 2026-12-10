<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    protected $table = 'sponsor';
    public $timestamps = false;

    protected $fillable = ['nama', 'gambar', 'status', 'website', 'kontak', 'urutan'];

    public function getGambarUrlAttribute(): ?string
    {
        return Media::url($this->gambar);
    }
}
