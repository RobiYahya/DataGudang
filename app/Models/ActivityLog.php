<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    // Maps to histori_aktivitas table
    protected $table = 'histori_aktivitas';
    protected $primaryKey = 'id_histori';

    protected $fillable = [
        'id_user',
        'nama_user',
        'aksi',
        'id_kategori',
        'item_id',
        'deskripsi',
    ];

    // Append-only audit log — uses 'tanggal' as created_at, no updated_at
    const CREATED_AT = 'tanggal';
    const UPDATED_AT = null;

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public static function log(
        string $aksi,
        string $deskripsi,
        ?int $idKategori = null,
        ?string $itemId = null
    ): void {
        static::create([
            'id_user'     => auth()->id(),
            'nama_user'   => auth()->user()?->nama ?? 'Unknown', // simpan nama saat ini, tetap ada meski user dihapus
            'aksi'        => $aksi,
            'id_kategori' => $idKategori,
            'item_id'     => $itemId,
            'deskripsi'   => $deskripsi,
        ]);
    }
}
