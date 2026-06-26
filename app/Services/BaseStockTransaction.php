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
            $oldItem = Barang::withTrashed()
                ->where('id_barang', $transaction->id_barang)
                ->lockForUpdate()
                ->first();

            if ($oldItem) {
                $this->revertStock($oldItem, $transaction->jumlah); // Undo previous stock effect
            }

            $newItem = Barang::withTrashed()
                ->where('id_barang', $validated['id_barang'])
                ->lockForUpdate()
                ->first();

            if (!$newItem) {
                throw new \Exception('Item not found. It may have been permanently deleted.');
            }

            $this->validateBeforeUpdate($newItem, $validated['jumlah']);

            $transaction->update([
                'id_barang' => $validated['id_barang'],
                'jumlah'    => $validated['jumlah'],
                'tanggal'   => $validated['tanggal'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            $this->processStock($newItem, $validated['jumlah']); // Apply new stock effect

            ActivityLog::log(
                'update',
                'Updated ' . strtolower($this->getLogPrefix()) . ' item: '
                    . $newItem->nama_barang . ' (' . $validated['jumlah'] . ' units)',
                $newItem->id_kategori,
                $newItem->formatted_id
            );
        });
    }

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
