<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Support\Facades\DB;

class TransaksiKeluar extends BaseStockTransaction
{
    /**
     * Kurangi stok secara ATOMIC di level DB.
     *
     * Satu query UPDATE dengan kondisi WHERE stok >= jumlah memastikan
     * tidak ada window race condition — stok tidak bisa negatif
     * bahkan jika dua request concurrent lolos dari lockForUpdate.
     */
    public function prosesStok(Barang $barang, int $jumlah): void
    {
        $updated = DB::table('barang')
            ->where('id_barang', $barang->id_barang)
            ->where('stok', '>=', $jumlah)
            ->whereNull('deleted_at')
            ->decrement('stok', $jumlah);

        if (!$updated) {
            // Refresh model supaya pesan error menampilkan stok terkini
            $barang->refresh();
            throw new \Exception('Insufficient stock! Current stock: ' . $barang->stok . ' units');
        }
    }

    /**
     * Kembalikan stok saat record dihapus atau diupdate (rollback efek).
     */
    public function kembalikanStok(Barang $barang, int $jumlah): void
    {
        $barang->increment('stok', $jumlah);
    }

    public function buatRecord(int $idBarang, int $jumlah, string $tanggal, ?string $deskripsi): void
    {
        BarangKeluar::create([
            'id_barang' => $idBarang,
            'id_user'   => auth()->id(),
            'jumlah'    => $jumlah,
            'tanggal'   => $tanggal,
            'deskripsi' => $deskripsi,
        ]);
    }

    public function getLogPrefix(): string
    {
        return 'Outgoing';
    }

    public function getLabel(): string
    {
        return 'barang_keluar';
    }

    /**
     * Early non-atomic check untuk UX yang lebih baik (menampilkan pesan
     * sebelum ke DB). Atomisitas sesungguhnya dijamin oleh prosesStok().
     */
    protected function validasiSebelumUpdate(Barang $barang, int $jumlah): void
    {
        if ($barang->stok < $jumlah) {
            throw new \Exception('Insufficient stock! Available stock: ' . $barang->stok . ' units');
        }
    }
}