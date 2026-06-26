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
        $activityLogs = ActivityLog::with(['user', 'kategori'])
            ->when($search, fn($q) => $q->where('aksi', 'like', "%{$search}%")
                                        ->orWhere('item_id', 'like', "%{$search}%")
                                        ->orWhere('deskripsi', 'like', "%{$search}%")
                                        ->orWhereHas('user', fn($q2) => $q2->where('nama', 'like', "%{$search}%"))
                                        ->orWhereHas('kategori', fn($q2) => $q2->where('nama_kategori', 'like', "%{$search}%")))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->latest('tanggal')->paginate(10)->withQueryString();

        // Parse item_id (e.g. "itm001") to numeric ID, then lookup nama_barang
        $numericIds = $activityLogs
            ->filter(fn($log) => !empty($log->item_id))
            ->map(fn($log) => (int) preg_replace('/[^0-9]/', '', $log->item_id))
            ->filter()
            ->unique()
            ->values();

        $barangMap = Barang::withTrashed()
            ->whereIn('id_barang', $numericIds)
            ->pluck('nama_barang', 'id_barang');

        return view('activity_logs.index', compact('activityLogs', 'search', 'tanggal', 'barangMap'));
    }
}
