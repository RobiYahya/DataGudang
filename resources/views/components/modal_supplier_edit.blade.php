<!-- Modal Edit Supplier -->
<div id="modal-supplier-edit" class="modal-overlay hidden">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Edit Supplier</h3>
            <button onclick="closeModal('modal-supplier-edit')" class="modal-close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <form id="form-edit-supplier" action="" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal_id" value="modal-supplier-edit">
                <input type="hidden" name="supplier_id" id="edit_supplier_id">

                {{-- Section: Company Profile --}}
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Company Profile</p>
                <div class="form-group">
                    <label for="edit_nama_supplier" class="form-label">Supplier Name</label>
                    <input type="text" name="nama_supplier" id="edit_nama_supplier" class="form-input" required
                           value="{{ old('nama_supplier') }}">
                    @error('nama_supplier')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="edit_alamat_supplier" class="form-label">Address</label>
                    <textarea name="alamat" id="edit_alamat_supplier" class="form-input" rows="3"
                              placeholder="Enter supplier address" required>{{ old('alamat') }}</textarea>
                </div>

                {{-- Section: Contact Information --}}
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3 mt-4">Contact Information</p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="edit_kontak_supplier" class="form-label">Contact Person</label>
                        <input type="text" name="kontak" id="edit_kontak_supplier" class="form-input"
                               placeholder="Enter contact person" autocomplete="off" required
                               value="{{ old('kontak') }}">
                    </div>
                    <div class="form-group">
                        <label for="edit_divisi_supplier" class="form-label">Division</label>
                        <input type="text" name="divisi" id="edit_divisi_supplier" class="form-input"
                               placeholder="Enter division" autocomplete="off" required
                               value="{{ old('divisi') }}">
                        @error('divisi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="edit_email_supplier" class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email_supplier" class="form-input"
                               placeholder="Enter supplier email" autocomplete="nope" required
                               value="{{ old('email') }}">
                        @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="edit_telepon_supplier" class="form-label">Phone Number</label>
                        <input type="text" name="no_telp" id="edit_telepon_supplier" class="form-input"
                               placeholder="10–13 digits" required
                               value="{{ old('no_telp') }}"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="13">
                        @error('no_telp')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modal-supplier-edit')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditSupplierModal(id, nama, divisi, kontak, telepon, email, alamat) {
    document.getElementById('form-edit-supplier').action = '{{ route('supplier.update', ':id') }}'.replace(':id', id);
    document.getElementById('edit_supplier_id').value    = id;
    document.getElementById('edit_nama_supplier').value  = nama;
    document.getElementById('edit_divisi_supplier').value = divisi || '';
    document.getElementById('edit_kontak_supplier').value = kontak || '';
    document.getElementById('edit_telepon_supplier').value = telepon || '';
    document.getElementById('edit_email_supplier').value  = email || '';
    document.getElementById('edit_alamat_supplier').value = alamat || '';
    openModal('modal-supplier-edit');
}
</script>