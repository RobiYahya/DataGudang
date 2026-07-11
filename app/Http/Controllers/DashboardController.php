<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Kategori;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $barangMasukHariIni  = BarangMasuk::whereDate('tanggal', $today)->sum('jumlah');  // Incoming today
        $barangKeluarHariIni = BarangKeluar::whereDate('tanggal', $today)->sum('jumlah'); // Outgoing today
        $totalStok           = Barang::sum('stok');
        $totalKategori       = Kategori::count();
        $totalSupplier       = Supplier::count();

        // Items at or below minimum stock threshold
        $barangLowStock = Barang::with(['kategori', 'supplier'])
            ->whereColumn('stok', '<=', 'min_stok')
            ->paginate(10)->withQueryString();

        return view('dashboard', compact(
            'barangMasukHariIni',
            'barangKeluarHariIni',
            'totalStok',
            'totalKategori',
            'totalSupplier',
            'barangLowStock'
        ));
    }
}
