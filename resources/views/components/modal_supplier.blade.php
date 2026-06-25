<!-- Modal Supplier -->
<div id="modal-supplier" class="modal-overlay hidden">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Add Supplier</h3>
            <button onclick="closeModal('modal-supplier')" class="modal-close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_modal_id" value="modal-supplier">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-group md:col-span-2">
                        <label for="nama_supplier" class="form-label">Supplier Name</label>
                        <input type="text" name="nama_supplier" id="nama_supplier" class="form-input" placeholder="Enter supplier name" required>
                        @error('nama_supplier')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="divisi_supplier" class="form-label">Division</label>
                        <input type="text" name="divisi" id="divisi_supplier" class="form-input" placeholder="Enter division">
                        @error('divisi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="kontak_supplier" class="form-label">Contact Person</label>
                        <input type="text" name="kontak" id="kontak_supplier" class="form-input" placeholder="Enter contact person">
                        @error('kontak')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="telepon_supplier" class="form-label">Phone Number</label>
                        <input type="text" name="no_telp" id="telepon_supplier" class="form-input" placeholder="Enter 10–13 digit phone number" required oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="13">
                        @error('no_telp')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email_supplier" class="form-label">Email</label>
                        <input type="email" name="email" id="email_supplier" class="form-input" placeholder="Enter supplier email">
                        @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group md:col-span-2">
                        <label for="alamat_supplier" class="form-label">Address</label>
                        <textarea name="alamat" id="alamat_supplier" class="form-input" rows="3" placeholder="Enter supplier address"></textarea>
                        @error('alamat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="closeModal('modal-supplier')" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>