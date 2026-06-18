<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';

    // id_divisi dihapus — tabel divisi tidak ada di ERD & database
    protected $fillable = ['nama_supplier', 'divisi', 'kontak', 'no_telp', 'email', 'alamat'];

    protected $appends = ['formatted_id'];

    public function getFormattedIdAttribute()
    {
        return 'sup' . str_pad($this->id_supplier, 3, '0', STR_PAD_LEFT);
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_supplier', 'id_supplier');
    }
}
