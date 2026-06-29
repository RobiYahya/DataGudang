@extends('layouts.app')

@section('title', 'Categories - Magura')

@section('content')
    <div class="card-header">
        <div>
            <h1 class="card-title">Categories</h1>
            <p class="card-subtitle">Manage category data</p>
        </div>
        <div class="mt-4 sm:mt-0">
            @if(auth()->user()->role === 'admin')
            <button onclick="openModal('modal-kategori')" class="btn btn-primary">+ Add Category</button>
            @endif
        </div>
    </div>


    <form method="GET" action="{{ route('kategori.index') }}" class="mb-4 flex flex-wrap justify-end items-center gap-2" data-live-search>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search category name..." class="form-input max-w-sm">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search)<a href="{{ route('kategori.index') }}" class="btn btn-secondary">Clear</a>@endif
    </form>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell">Category ID</th>
                        <th class="table-header-cell">Category Name</th>
                        <th class="table-header-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $item)
                    <tr class="table-body-row">
                        <td class="table-cell-mono">{{ $item->formatted_id }}</td>
                        <td class="table-cell">{{ $item->nama_kategori }}</td>
                        <td class="table-cell">
                            @if(auth()->user()->role === 'admin')
                            <div class="action-buttons">
                                <button onclick="openEditKategoriModal({{ json_encode($item->id_kategori) }}, {{ json_encode($item->nama_kategori) }})" class="btn btn-sm btn-primary">Edit</button>
                                <form id="delete-kategori-{{ $item->id_kategori }}" action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" class="contents">
                                    @csrf
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="confirmDelete('delete-kategori-{{ $item->id_kategori }}', {{ json_encode($item->nama_kategori) }}, 'Category')">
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
                        <td colspan="3" class="empty-state">No category data yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $kategori->links() }}
    </div>
    @include('components.modal_kategori')
    @include('components.modal_kategori_edit')
@endsection