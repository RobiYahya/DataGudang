<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangMasuk;

class IncomingTransaction extends BaseStockTransaction
{
    public function processStock(Barang $barang, int $jumlah): void
    {
        $barang->increment('stok', $jumlah);
    }

    public function revertStock(Barang $barang, int $jumlah): void
    {
        $barang->decrement('stok', $jumlah);
    }

    public function createRecord(int $idBarang, int $jumlah, string $tanggal, ?string $deskripsi): void
    {
        BarangMasuk::create([
            'id_barang' => $idBarang,
            'id_user'   => auth()->id(),
            'jumlah'    => $jumlah,
            'tanggal'   => $tanggal,
            'deskripsi' => $deskripsi,
        ]);
    }

    public function getLogPrefix(): string { return 'Incoming'; }

    public function getLabel(): string { return 'barang_masuk'; }
}