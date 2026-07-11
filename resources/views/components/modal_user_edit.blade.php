<!-- Modal Edit User -->
<div id="modal-user-edit" class="modal-overlay hidden">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Edit User</h3>
            <button onclick="closeModal('modal-user-edit')" class="modal-close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="form-edit-user" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal_id" value="modal-user-edit">
                <input type="hidden" name="user_id" id="edit_user_id">

                {{-- Row 1: Employee ID (read-only) | Role --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Employee ID</label>
                        <input type="text" id="edit_id_pegawai" class="form-input bg-gray-100 cursor-not-allowed"
                               readonly disabled>
                    </div>
                    <div class="form-group">
                        <label for="edit_role" class="form-label">Role</label>
                        <select name="role" id="edit_role" class="form-input" required>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                        </select>
                    </div>
                </div>

                {{-- Row 2: Name (full width) --}}
                <div class="form-group">
                    <label for="edit_name" class="form-label">Name</label>
                    <input type="text" name="nama" id="edit_name" class="form-input" required
                           value="{{ old('nama') }}">
                    @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 3: Email (full width) --}}
                <div class="form-group">
                    <label for="edit_email" class="form-label">Email</label>
                    <input type="email" name="email" id="edit_email" class="form-input"
                           placeholder="Enter email address"
                           value="{{ old('email') }}">
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 4: Password | Confirm Password --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="edit_password" class="form-label">New Password <span class="text-gray-400 font-normal">(optional)</span></label>
                        <div class="relative">
                            <input type="password" name="password" id="edit_password" class="form-input pr-10"
                                   placeholder="Leave blank to keep current">
                            <button type="button" onclick="togglePw('edit_password', this)"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700" tabindex="-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="edit_password_confirmation" class="form-label">Confirm Password</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="edit_password_confirmation"
                                   class="form-input pr-10" placeholder="Confirm new password">
                            <button type="button" onclick="togglePw('edit_password_confirmation', this)"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700" tabindex="-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modal-user-edit')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>