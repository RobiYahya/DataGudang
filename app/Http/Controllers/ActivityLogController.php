<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search', '');
        $tanggal = $request->input('tanggal', '');
        // Map human-readable action labels to DB raw values
        $aksiMap = [
            'add'      => 'create',
            'edit'     => 'update',
            'delete'   => 'delete',
            'incoming' => 'barang_masuk',
            'outgoing' => 'barang_keluar',
        ];
        $aksiSearch = $aksiMap[strtolower(trim($search))] ?? $search;

        $activityLogs = ActivityLog::with(['user', 'kategori'])
            ->when($search, fn($q) => $q->where(function ($inner) use ($aksiSearch, $search) {
                $inner->where('aksi', 'like', "%{$aksiSearch}%")
                      ->orWhere('item_id', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%")
                      ->orWhere('nama_user', 'like', "%{$search}%")  // search langsung dari kolom nama_user
                      ->orWhereHas('user', fn($q2) => $q2->where('nama', 'like', "%{$search}%"))
                      ->orWhereHas('kategori', fn($q2) => $q2->where('nama_kategori', 'like', "%{$search}%"));
            }))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->latest('tanggal')->paginate(10)->withQueryString();

        // Resolve item_id (format: "itmNNN") to barang names — only resolve barang IDs (itm prefix)
        $numericIds = $activityLogs
            ->filter(fn($log) => !empty($log->item_id) && preg_match('/^itm(\d+)$/i', $log->item_id))
            ->map(function ($log) {
                preg_match('/^itm(\d+)$/i', $log->item_id, $m);
                return (int) $m[1];
            })
            ->filter()
            ->unique()
            ->values();

        $barangMap = $numericIds->isNotEmpty()
            ? Barang::withTrashed()->whereIn('id_barang', $numericIds)->pluck('nama_barang', 'id_barang')
            : collect();

        return view('activity_logs.index', compact('activityLogs', 'search', 'tanggal', 'barangMap'));
    }
}
