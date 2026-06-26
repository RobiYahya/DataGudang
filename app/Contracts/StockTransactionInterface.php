<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface StockTransactionInterface
{
    public function store(Request $request): void;
    public function update(array $validated, $transaction): void;
    public function destroy($transaction): void;
    public function processStock(\App\Models\Barang $barang, int $jumlah): void;
    public function revertStock(\App\Models\Barang $barang, int $jumlah): void;
    public function createRecord(int $idBarang, int $jumlah, string $tanggal, ?string $deskripsi): void;
    public function getLogPrefix(): string;
    public function getLabel(): string;
}
