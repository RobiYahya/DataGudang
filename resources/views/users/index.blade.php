@extends('layouts.app')

@section('title', 'User Management - MAGURA')

@section('content')
    <div class="card-header">
        <div>
            <h1 class="card-title">User Management</h1>
            <p class="card-subtitle">Manage Admin and Manager accounts</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="openModal('modal-user')" class="btn btn-primary">+ Add User</button>
        </div>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex flex-wrap justify-end items-center gap-2" data-live-search>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search name, email, employee ID..." class="form-input max-w-sm">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search)<a href="{{ route('users.index') }}" class="btn btn-secondary">Clear</a>@endif
    </form>

    <div class="table-container">
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="table-header">
                    <tr>
                        <th class="table-header-cell">Employee ID</th>
                        <th class="table-header-cell">Name</th>
                        <th class="table-header-cell">Email</th>
                        <th class="table-header-cell">Role</th>
                        <th class="table-header-cell">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="table-body-row">
                        <td class="table-cell-mono">{{ $user->id_pegawai ?? '-' }}</td>
                        <td class="table-cell">{{ $user->nama }}</td>
                        <td class="table-cell-muted">{{ $user->email ?? '-' }}</td>
                        <td class="table-cell">
                            @if($user->role === 'admin')
                                <span class="badge badge-primary">Admin</span>
                            @elseif($user->role === 'manager')
                                <span class="badge badge-secondary">Manager</span>
                            @endif
                        </td>
                        <td class="table-cell">
                            <div class="action-buttons">
                                <button onclick="openEditUserModal(
                                    {{ json_encode($user->id_user) }},
                                    {{ json_encode($user->id_pegawai) }},
                                    {{ json_encode($user->nama) }},
                                    {{ json_encode($user->email) }},
                                    {{ json_encode($user->role) }}
                                )" class="btn btn-sm btn-primary">Edit</button>
                                @if($user->id_user !== auth()->user()->id_user)
                                <form id="delete-user-{{ $user->id_user }}" action="{{ route('users.destroy', $user->id_user) }}" method="POST" class="contents">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger"
                                            onclick="confirmDelete('delete-user-{{ $user->id_user }}', {{ json_encode($user->nama) }}, 'User')">
                                        Delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-state">No user data yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>
    @include('components.modal_user')
    @include('components.modal_user_edit')

    <script>
    function openEditUserModal(id, idPegawai, name, email, role) {
        document.getElementById('form-edit-user').action = '{{ route('users.update', ':id') }}'.replace(':id', id);
        document.getElementById('edit_user_id').value    = id;
        document.getElementById('edit_id_pegawai').value = idPegawai || '';
        document.getElementById('edit_name').value       = name;
        document.getElementById('edit_email').value      = email || '';
        document.getElementById('edit_role').value       = role;
        document.getElementById('edit_password').value   = '';
        document.getElementById('edit_password_confirmation').value = '';
        openModal('modal-user-edit');
    }
    </script>
@endsection