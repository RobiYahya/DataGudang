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

    // Same-item update: apply net delta to avoid intermediate negative stok (UNSIGNED column)
    protected function applyDelta(Barang $barang, int $oldQty, int $newQty): void
    {
        $delta = $newQty - $oldQty;
        if ($delta > 0) {
            $barang->increment('stok', $delta);
        } elseif ($delta < 0) {
            if ($barang->stok < abs($delta)) {
                $barang->refresh();
                throw new \Exception('Cannot reduce: stock would become negative. Current stock: ' . $barang->stok . ' units.');
            }
            $barang->decrement('stok', abs($delta));
        }
        // delta == 0: only date/description changed, no stock adjustment needed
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