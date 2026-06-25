@extends('layouts.app')

@section('title', 'Items - Magura')

@section('content')
    <div class="card-header">
        <div>
            <h1 class="card-title">Items</h1>
            <p class="card-subtitle">Manage item data</p>
        </div>
        <div class="mt-4 sm:mt-0">
            @if(auth()->user()->role === 'admin')
            <button onclick="openModal('modal-barang')" class="btn btn-primary">+ Add Item</button>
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

    <form method="GET" action="{{ route('barang.index') }}" class="mb-4 flex flex-wrap justify-end items-center gap-2" data-live-search>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search item name..." class="form-input max-w-sm">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search)<a href="{{ route('barang.index') }}" class="btn btn-secondary">Clear</a>@endif
    </form>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell">Item ID</th>
                        <th class="table-header-cell">Item Name</th>
                        <th class="table-header-cell">Category</th>
                        <th class="table-header-cell">Supplier</th>
                        <th class="table-header-cell">Stock</th>
                        <th class="table-header-cell">Min Stock</th>
                        <th class="table-header-cell">Purchase Price</th>
                        <th class="table-header-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $index => $item)
                    <tr class="table-body-row">
                        <td class="table-cell-mono">{{ $item->formatted_id }}</td>
                        <td class="table-cell">{{ $item->nama_barang }}</td>
                        <td class="table-cell-muted">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td class="table-cell-muted">{{ $item->supplier->nama_supplier ?? '-' }}</td>
                        <td class="table-cell">{{ $item->stok }}</td>
                        <td class="table-cell-muted">{{ $item->min_stok }}</td>
                        <td class="table-cell-muted">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="table-cell">
                            @if(auth()->user()->role === 'admin')
                            <div class="action-buttons">
                                <button onclick="openEditBarangModal({{ json_encode($item->id_barang) }}, {{ json_encode($item->nama_barang) }}, {{ json_encode($item->id_kategori) }}, {{ json_encode($item->id_supplier) }}, {{ json_encode($item->min_stok) }}, {{ json_encode($item->harga) }})" class="btn btn-sm btn-primary">Edit</button>
                                <form id="delete-barang-{{ $item->id_barang }}" action="{{ route('barang.destroy', $item->id_barang) }}" method="POST" class="contents">
                                    @csrf
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="confirmDelete('delete-barang-{{ $item->id_barang }}', {{ json_encode($item->nama_barang) }}, 'Item')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">No item data yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $barang->links() }}
    </div>
    <x-barang-modal mode="create" :kategori="$kategori" :supplier="$supplier" />
    <x-barang-modal mode="edit" :kategori="$kategori" :supplier="$supplier" />
@endsection