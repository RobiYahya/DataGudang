@props(['type', 'mode', 'barang'])

@php
    $modalId = $mode === 'edit' ? "modal-edit-barang-{$type}" : "modal-barang-{$type}";
    $formId  = "form-edit-barang-{$type}";
    $s2Id    = "s2-{$modalId}";

    if ($type === 'masuk') {
        $title = $mode === 'edit' ? 'Edit Incoming Item' : 'Add Incoming Item';
    } else {
        $title = $mode === 'edit' ? 'Edit Outgoing Item' : 'Add Outgoing Item';
    }

    $jumlahId     = $mode === 'edit' ? "edit_jumlah_{$type}"     : "jumlah_{$type}";
    $tanggalId    = $mode === 'edit' ? "edit_tanggal_{$type}"    : "tanggal_{$type}";
    $keteranganId = $mode === 'edit' ? "edit_keterangan_{$type}" : "keterangan_{$type}";
    $hiddenId     = "edit_id_{$type}";
@endphp

<!-- Modal Stock Transaction ({{ $type }} / {{ $mode }}) -->
<div id="{{ $modalId }}" class="modal-overlay hidden">
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">{{ $title }}</h3>
            <button onclick="closeModal('{{ $modalId }}')" class="modal-close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            @if($mode === 'create')
                <form action="{{ $type === 'masuk' ? route('barang_masuk.store') : route('barang_keluar.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_modal_id" value="{{ $modalId }}">
                    <div class="grid grid-cols-1 gap-4">

                        {{-- Row 1: Date (full width) --}}
                        <div class="form-group">
                            <label for="{{ $tanggalId }}" class="form-label">Date</label>
                            <input type="date" name="tanggal" id="{{ $tanggalId }}"
                                   value="{{ date('Y-m-d') }}"
                                   class="form-input bg-gray-100 cursor-not-allowed"
                                   required readonly>
                            @error('tanggal')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Row 2: Item + Quantity (side by side) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="{{ $s2Id }}" class="form-label">Item</label>
                                <select name="id_barang"
                                        id="{{ $s2Id }}"
                                        class="s2-barang w-full"
                                        required>
                                    <option value="">-- Select Item --</option>
                                    @foreach($barang as $b)
                                    @if(!$b->deleted_at)
                                    <option value="{{ $b->id_barang }}" {{ old('id_barang') == $b->id_barang ? 'selected' : '' }}>
                                        {{ $b->nama_barang }} (Stock: {{ $b->stok }})
                                    </option>
                                    @endif
                                    @endforeach
                                </select>
                                @error('id_barang')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="{{ $jumlahId }}" class="form-label">Quantity</label>
                                <input type="number" name="jumlah" id="{{ $jumlahId }}"
                                       value="{{ old('jumlah', 1) }}" min="1" class="form-input" required
                                       oninvalid="this.setCustomValidity('Value can\'t be negative or zero.')"
                                       oninput="this.setCustomValidity('')">
                                @error('jumlah')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Row 3: Description textarea --}}
                        <div class="form-group">
                            <label for="{{ $keteranganId }}" class="form-label">Description</label>
                            <textarea name="deskripsi" id="{{ $keteranganId }}"
                                      class="form-input resize-none"
                                      rows="4"
                                      placeholder="Enter description"
                                      required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal('{{ $modalId }}')" class="btn btn-secondary">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            @else
                <form id="{{ $formId }}" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal_id" value="{{ $modalId }}">
                    <input type="hidden" name="id" id="{{ $hiddenId }}">
                    <div class="grid grid-cols-1 gap-4">

                        {{-- Row 1: Date (full width) --}}
                        <div class="form-group">
                            <label for="{{ $tanggalId }}" class="form-label">Date</label>
                            <input type="date" name="tanggal" id="{{ $tanggalId }}"
                                   value="{{ old('tanggal') }}"
                                   class="form-input bg-gray-100 cursor-not-allowed"
                                   required readonly>
                        </div>

                        {{-- Row 2: Item + Quantity (side by side) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="{{ $s2Id }}" class="form-label">Item</label>
                                <select name="id_barang"
                                        id="{{ $s2Id }}"
                                        class="s2-barang w-full"
                                        required>
                                    <option value="">-- Select Item --</option>
                                    @foreach($barang as $b)
                                    <option value="{{ $b->id_barang }}"
                                        {{ old('id_barang') == $b->id_barang ? 'selected' : '' }}
                                        {{ $b->deleted_at ? 'disabled' : '' }}>
                                        {{ $b->nama_barang }}{{ $b->deleted_at ? ' (Deleted)' : '' }} (Stock: {{ $b->stok }})
                                    </option>
                                    @endforeach
                                </select>
                             @error('id_barang')
                             <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                             @enderror
                            </div>
                            <div class="form-group">
                                <label for="{{ $jumlahId }}" class="form-label">Quantity</label>
                                <input type="number" name="jumlah" id="{{ $jumlahId }}"
                                       value="{{ old('jumlah') }}" min="1" class="form-input" required
                                       oninvalid="this.setCustomValidity('Value can\'t be negative or zero.')"
                                       oninput="this.setCustomValidity('')">
                                @error('jumlah')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Row 3: Description textarea --}}
                        <div class="form-group">
                            <label for="{{ $keteranganId }}" class="form-label">Description</label>
                            <textarea name="deskripsi" id="{{ $keteranganId }}"
                                      class="form-input resize-none"
                                      rows="4"
                                      placeholder="Enter description"
                                      required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal('{{ $modalId }}')" class="btn btn-secondary">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>

                @if($type === 'masuk')
                <script>
                function openEditModalMasuk(id, barangId, jumlah, tanggal, keterangan) {
                    const form = document.getElementById('form-edit-barang-masuk');
                    form.action = '{{ route('barang_masuk.update', ':id') }}'.replace(':id', id);
                    document.getElementById('edit_id_masuk').value     = id;
                    document.getElementById('edit_jumlah_masuk').value  = jumlah;

                    const dateInput = document.getElementById('edit_tanggal_masuk');
                    dateInput.value = tanggal;
                    dateInput.min   = tanggal;
                    dateInput.max   = tanggal;

                    document.getElementById('edit_keterangan_masuk').value = keterangan || '';

                    // Set native select value BEFORE openModal so Select2 reads it on init
                    document.getElementById('s2-modal-edit-barang-masuk').value = barangId;

                    openModal('modal-edit-barang-masuk');
                }
                </script>
                @else
                <script>
                function openEditModalKeluar(id, barangId, jumlah, tanggal, keterangan) {
                    const form = document.getElementById('form-edit-barang-keluar');
                    form.action = '{{ route('barang_keluar.update', ':id') }}'.replace(':id', id);
                    document.getElementById('edit_id_keluar').value     = id;
                    document.getElementById('edit_jumlah_keluar').value  = jumlah;

                    const dateInput = document.getElementById('edit_tanggal_keluar');
                    dateInput.value = tanggal;
                    dateInput.min   = tanggal;
                    dateInput.max   = tanggal;

                    document.getElementById('edit_keterangan_keluar').value = keterangan || '';

                    // Set native select value BEFORE openModal so Select2 reads it on init
                    document.getElementById('s2-modal-edit-barang-keluar').value = barangId;

                    openModal('modal-edit-barang-keluar');
                }
                </script>
                @endif
            @endif
        </div>
    </div>
</div>