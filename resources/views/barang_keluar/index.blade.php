@extends('layouts.app')

@section('title', 'Outgoing Items - Magura')

@section('content')
    <div class="card-header">
        <div>
            <h1 class="card-title">Outgoing Items</h1>
            <p class="card-subtitle">Outgoing items history</p>
        </div>
        <div class="mt-4 sm:mt-0">
            @if(auth()->user()->role === 'admin')
            <button onclick="openModal('modal-barang-keluar')" class="btn btn-primary">+ Outgoing</button>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
    @endif

    <form method="GET" action="{{ route('barang_keluar.index') }}" class="mb-4 flex flex-wrap justify-end items-center gap-2" data-live-search>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search item or description..." class="form-input w-52">
        <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="form-input w-40" title="Filter by date">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search || ($tanggal ?? ''))<a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary">Clear</a>@endif
    </form>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell">Transaction ID</th>
                        <th class="table-header-cell">Item ID</th>
                        <th class="table-header-cell">Item</th>
                        <th class="table-header-cell">Quantity</th>
                        <th class="table-header-cell">Date</th>
                        <th class="table-header-cell">Description</th>
                        <th class="table-header-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangKeluar as $index => $item)
                    <tr class="table-body-row">
                        <td class="table-cell-mono">{{ $item->formatted_id }}</td>
                        <td class="table-cell-mono">{{ $item->barang->formatted_id ?? '-' }}</td>
                        <td class="table-cell">
                            {{ $item->barang->nama_barang ?? '-' }}
                            @if($item->barang && $item->barang->trashed())
                                <span class="text-xs text-red-400 font-medium">(Deleted)</span>
                            @endif
                        </td>
                        <td class="table-cell">{{ $item->jumlah }}</td>
                        <td class="table-cell-muted">{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</td>
                        <td class="table-cell-muted">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="table-cell">
                            @if(auth()->user()->role === 'admin')
                            @if($item->barang && $item->barang->trashed())
                                {{-- Barang sudah dihapus: record ini read-only --}}
                                <span class="inline-flex items-center gap-1 text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    Locked
                                </span>
                            @else
                            <div class="action-buttons">
                                <button onclick="openEditModalKeluar({{ json_encode($item->id_keluar) }}, {{ json_encode($item->id_barang) }}, {{ json_encode($item->jumlah) }}, {{ json_encode($item->tanggal) }}, {{ json_encode($item->deskripsi) }}, {{ json_encode($item->barang->nama_barang ?? '') }})" class="btn btn-sm btn-primary">Edit</button>
                                <form id="delete-keluar-{{ $item->id_keluar }}" action="{{ route('barang_keluar.destroy', $item->id_keluar) }}" method="POST" class="contents">
                                    @csrf
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="confirmDelete('delete-keluar-{{ $item->id_keluar }}', {{ json_encode($item->barang->nama_barang ?? $item->formatted_id) }}, 'Outgoing Record')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            @endif
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-state">No outgoing items data yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $barangKeluar->links() }}
    </div>
    <x-stock-transaction-modal type="keluar" mode="create" :barang="$barang" />
    <x-stock-transaction-modal type="keluar" mode="edit" :barang="$barang" />
@endsection