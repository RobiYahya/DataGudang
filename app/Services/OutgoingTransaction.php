<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Support\Facades\DB;

class OutgoingTransaction extends BaseStockTransaction
{
    // Atomic DB-level decrement — prevents negative stock under concurrent requests
    public function processStock(Barang $barang, int $jumlah): void
    {
        $updated = DB::table('barang')
            ->where('id_barang', $barang->id_barang)
            ->where('stok', '>=', $jumlah)
            ->whereNull('deleted_at')
            ->decrement('stok', $jumlah);

        if (!$updated) {
            $barang->refresh();
            throw new \Exception('Insufficient stock! Current stock: ' . $barang->stok . ' units');
        }
    }

    public function revertStock(Barang $barang, int $jumlah): void
    {
        $barang->increment('stok', $jumlah);
    }

    public function createRecord(int $idBarang, int $jumlah, string $tanggal, ?string $deskripsi): void
    {
        BarangKeluar::create([
            'id_barang' => $idBarang,
            'id_user'   => auth()->id(),
            'jumlah'    => $jumlah,
            'tanggal'   => $tanggal,
            'deskripsi' => $deskripsi,
        ]);
    }

    public function getLogPrefix(): string { return 'Outgoing'; }

    public function getLabel(): string { return 'barang_keluar'; }

    // Pre-update UX check (non-atomic); atomicity is guaranteed by processStock()
    protected function validateBeforeUpdate(Barang $barang, int $jumlah): void
    {
        if ($barang->stok < $jumlah) {
            throw new \Exception('Insufficient stock! Available stock: ' . $barang->stok . ' units');
        }
    }
}