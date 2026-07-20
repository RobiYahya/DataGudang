@extends('layouts.app')

@section('title', 'Activity Logs - Magura')

@section('content')
    <div class="card-header">
        <div>
            <h1 class="card-title">Activity Logs</h1>
            <p class="card-subtitle">View admin activities</p>
        </div>
    </div>

    <form method="GET" action="{{ route('activity_logs.index') }}" class="mb-4 flex flex-wrap justify-end items-center gap-2" data-live-search>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search action, item ID, description..." class="form-input w-52">
        <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="form-input w-40" title="Filter by date">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search || ($tanggal ?? ''))<a href="{{ route('activity_logs.index') }}" class="btn btn-secondary">Clear</a>@endif
    </form>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell">Time</th>
                        <th class="table-header-cell">User</th>
                        <th class="table-header-cell">Action</th>
                        <th class="table-header-cell">Item</th>
                        <th class="table-header-cell">Category</th>
                        <th class="table-header-cell">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activityLogs as $log)
                    <tr class="table-body-row">
                        <td class="table-cell">{{ $log->tanggal ? \Carbon\Carbon::parse($log->tanggal)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="table-cell">{{ $log->nama_user ?? $log->user?->nama ?? 'Unknown' }}</td>
                        <td class="table-cell">
                            @if($log->aksi === 'create')
                                <span class="badge badge-green">Add</span>
                            @elseif($log->aksi === 'update')
                                <span class="badge badge-yellow">Edit</span>
                            @elseif($log->aksi === 'delete')
                                <span class="badge badge-red">Delete</span>
                            @elseif($log->aksi === 'barang_keluar')
                                <span class="badge badge-blue">Outgoing</span>
                            @elseif($log->aksi === 'barang_masuk')
                                <span class="badge badge-green">Incoming</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($log->aksi) }}</span>
                            @endif
                        </td>
                        <td class="table-cell">
                            @if($log->item_id)
                                @php
                                    $namaBarang = null;
                                    if (preg_match('/^itm(\d+)$/i', $log->item_id, $m)) {
                                        $namaBarang = $barangMap[(int) $m[1]] ?? null;
                                    }
                                @endphp
                                <span title="{{ $log->item_id }}">{{ $namaBarang ?? $log->item_id }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="table-cell">{{ $log->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="table-cell">{{ $log->deskripsi }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-state">No activity data yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $activityLogs->links() }}
    </div>
@endsection