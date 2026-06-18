<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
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
                                        ->orWhere('deskripsi', 'like', "%{$search}%"))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->latest('tanggal')->paginate(10)->withQueryString();
        return view('activity_logs.index', compact('activityLogs', 'search', 'tanggal'));
    }
}
