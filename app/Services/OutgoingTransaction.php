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

    // Same-item update: apply net delta in one step
    protected function applyDelta(Barang $barang, int $oldQty, int $newQty): void
    {
        $delta = $newQty - $oldQty; // positive = more going out
        if ($delta > 0) {
            // More going out — atomic decrement with stock check
            $updated = DB::table('barang')
                ->where('id_barang', $barang->id_barang)
                ->where('stok', '>=', $delta)
                ->whereNull('deleted_at')
                ->decrement('stok', $delta);
            if (!$updated) {
                $barang->refresh();
                throw new \Exception('Insufficient stock! Current stock: ' . $barang->stok . ' units.');
            }
        } elseif ($delta < 0) {
            // Less going out — add back to stock
            $barang->increment('stok', abs($delta));
        }
        // delta == 0: only date/description changed, no stock adjustment needed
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