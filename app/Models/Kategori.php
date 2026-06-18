<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori'];

    protected $appends = ['formatted_id'];

    public function getFormattedIdAttribute()
    {
        return 'cat' . str_pad($this->id_kategori, 3, '0', STR_PAD_LEFT);
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_kategori', 'id_kategori');
    }
}
