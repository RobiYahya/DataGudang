<?php

namespace App\Services;

use App\Contracts\StockTransactionInterface;
use App\Models\Barang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

abstract class BaseStockTransaction implements StockTransactionInterface
{
    public function store(Request $request): void
    {
        DB::transaction(function () use ($request) {
            $barang = Barang::withTrashed()
                ->where('id_barang', $request->id_barang)
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                throw new \Exception('Item not found. It may have been deleted.');
            }

            $this->createRecord($request->id_barang, $request->jumlah, $request->tanggal, $request->deskripsi);
            $this->processStock($barang, $request->jumlah);

            ActivityLog::log(
                $this->getLabel(),
                $this->getLogPrefix() . ' item: ' . $barang->nama_barang . ' (' . $request->jumlah . ' units)',
                $barang->id_kategori,
                $barang->formatted_id
            );
        });
    }

    public function update(array $validated, $transaction): void
    {
        DB::transaction(function () use ($validated, $transaction) {
            $isSameItem = (int) $transaction->id_barang === (int) $validated['id_barang'];

            if ($isSameItem) {
                // Same item: apply net delta in one step — avoids intermediate negative stok
                $barang = Barang::withTrashed()
                    ->where('id_barang', $validated['id_barang'])
                    ->lockForUpdate()
                    ->first();

                if (!$barang) {
                    throw new \Exception('Item not found. It may have been permanently deleted.');
                }

                $this->applyDelta($barang, (int) $transaction->jumlah, (int) $validated['jumlah']);
            } else {
                // Different item: revert old, then apply to new separately
                $oldItem = Barang::withTrashed()
                    ->where('id_barang', $transaction->id_barang)
                    ->lockForUpdate()
                    ->first();

                $newItem = Barang::withTrashed()
                    ->where('id_barang', $validated['id_barang'])
                    ->lockForUpdate()
                    ->first();

                if (!$newItem) {
                    throw new \Exception('Item not found. It may have been permanently deleted.');
                }

                if ($oldItem) {
                    $this->revertStock($oldItem, (int) $transaction->jumlah);
                }

                $this->validateBeforeUpdate($newItem, (int) $validated['jumlah']);
                $this->processStock($newItem, (int) $validated['jumlah']);

                $barang = $newItem;
            }

            $transaction->update([
                'id_barang' => $validated['id_barang'],
                'jumlah'    => $validated['jumlah'],
                'tanggal'   => $validated['tanggal'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            ActivityLog::log(
                'update',
                'Updated ' . strtolower($this->getLogPrefix()) . ' item: '
                    . $barang->nama_barang . ' (' . $validated['jumlah'] . ' units)',
                $barang->id_kategori,
                $barang->formatted_id
            );
        });
    }

    // Delta-based stock adjustment for same-item updates — implement in subclasses
    protected function applyDelta(Barang $barang, int $oldQty, int $newQty): void {}

    public function destroy($transaction): void
    {
        DB::transaction(function () use ($transaction) {
            $idBarang = $transaction->id_barang;
            $jumlah   = $transaction->jumlah;

            $transaction->delete();

            $barang = Barang::withTrashed()
                ->where('id_barang', $idBarang)
                ->lockForUpdate()
                ->first();

            if ($barang) {
                $this->revertStock($barang, $jumlah);

                ActivityLog::log(
                    'delete',
                    'Deleted ' . strtolower($this->getLogPrefix()) . ' item: '
                        . $barang->nama_barang . ' (' . $jumlah . ' units)',
                    $barang->id_kategori,
                    $barang->formatted_id
                );
            }
        });
    }

    // Override in subclass for pre-update validation (e.g. stock sufficiency check)
    protected function validateBeforeUpdate(Barang $barang, int $jumlah): void {}
}
