@props(['type', 'mode', 'barang'])

@php
    $modalId = $mode === 'edit' ? "modal-edit-barang-{$type}" : "modal-barang-{$type}";
    $formId  = "form-edit-barang-{$type}";
    $selectId = $mode === 'edit' ? "edit_barang_{$type}" : "barang_{$type}";
    $hiddenId = "edit_id_{$type}";

    if ($type === 'masuk') {
        $title = $mode === 'edit' ? 'Edit Incoming Item' : 'Add Incoming Item';
    } else {
        $title = $mode === 'edit' ? 'Edit Outgoing Item' : 'Add Outgoing Item';
    }

    $jumlahId    = $mode === 'edit' ? "edit_jumlah_{$type}"    : "jumlah_{$type}";
    $tanggalId   = $mode === 'edit' ? "edit_tanggal_{$type}"   : "tanggal_{$type}";
    $keteranganId = $mode === 'edit' ? "edit_keterangan_{$type}" : "keterangan_{$type}";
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group relative" id="ac-wrap-{{ $modalId }}"
                             data-barang='@json($barang->map(fn($b) => [
                                 "id"    => $b->id_barang,
                                 "label" => $b->nama_barang . " (Stock: " . $b->stok . ")"
                             ]))'>
                            <label class="form-label">Item</label>
                            <input type="text" id="ac-text-{{ $modalId }}"
                                   class="form-input" placeholder="Type item name..."
                                   autocomplete="off">
                            <input type="hidden" name="id_barang" id="ac-id-{{ $modalId }}">
                            <ul id="ac-list-{{ $modalId }}"
                                class="absolute z-50 bg-white border border-gray-200 rounded-lg shadow-lg
                                       w-full max-h-48 overflow-y-auto hidden mt-1">
                            </ul>
                            <p id="ac-err-{{ $modalId }}" class="text-red-500 text-sm mt-1 hidden">
                                Please select an item from the suggestion list.
                            </p>
                        </div>
                        <div class="form-group">
                            <label for="{{ $jumlahId }}" class="form-label">Quantity</label>
                            <input type="number" name="jumlah" id="{{ $jumlahId }}" value="1" min="1" class="form-input" required>
                            @error('jumlah')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="{{ $tanggalId }}" class="form-label">Date</label>
                         <input type="date" name="tanggal" id="{{ $tanggalId }}" value="{{ date('Y-m-d') }}" class="form-input bg-gray-100 cursor-not-allowed" required readonly>
                            @error('tanggal')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="{{ $keteranganId }}" class="form-label">Description</label>
                            <input type="text" name="deskripsi" id="{{ $keteranganId }}" class="form-input" placeholder="Enter description">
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group relative" id="ac-wrap-{{ $modalId }}"
                             data-barang='@json($barang->map(fn($b) => [
                                 "id"    => $b->id_barang,
                                 "label" => $b->nama_barang . " (Stock: " . $b->stok . ")"
                             ]))'>
                            <label class="form-label">Item</label>
                            <input type="text" id="ac-text-{{ $modalId }}"
                                   class="form-input" placeholder="Type item name..."
                                   autocomplete="off">
                            <input type="hidden" name="id_barang" id="ac-id-{{ $modalId }}">
                            <ul id="ac-list-{{ $modalId }}"
                                class="absolute z-50 bg-white border border-gray-200 rounded-lg shadow-lg
                                       w-full max-h-48 overflow-y-auto hidden mt-1">
                            </ul>
                            <p id="ac-err-{{ $modalId }}" class="text-red-500 text-sm mt-1 hidden">
                                Please select an item from the suggestion list.
                            </p>
                        </div>
                        <div class="form-group">
                            <label for="{{ $jumlahId }}" class="form-label">Quantity</label>
                            <input type="number" name="jumlah" id="{{ $jumlahId }}" min="1" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label for="{{ $tanggalId }}" class="form-label">Date</label>
                             <input type="date" name="tanggal" id="{{ $tanggalId }}" class="form-input bg-gray-100 cursor-not-allowed" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="{{ $keteranganId }}" class="form-label">Description</label>
                            <input type="text" name="deskripsi" id="{{ $keteranganId }}" class="form-input" placeholder="Enter description">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModal('{{ $modalId }}')" class="btn btn-secondary">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>

                @if($type === 'masuk')
                <script>
                function openEditModalMasuk(id, barangId, jumlah, tanggal, keterangan, namaBarang) {
                    const form = document.getElementById('form-edit-barang-masuk');
                    form.action = '{{ route('barang_masuk.update', ':id') }}'.replace(':id', id);
                    document.getElementById('edit_id_masuk').value = id;
                    document.getElementById('edit_jumlah_masuk').value = jumlah;
                    const dateInputMasuk = document.getElementById('edit_tanggal_masuk');
                    dateInputMasuk.value = tanggal;
                    dateInputMasuk.min   = tanggal;
                    dateInputMasuk.max   = tanggal;
                    document.getElementById('edit_keterangan_masuk').value = keterangan || '';
                    document.getElementById('ac-text-modal-edit-barang-masuk').value = namaBarang || '';
                    document.getElementById('ac-id-modal-edit-barang-masuk').value   = barangId;
                    openModal('modal-edit-barang-masuk');
                }
                </script>
                @else
                <script>
                function openEditModalKeluar(id, barangId, jumlah, tanggal, keterangan, namaBarang) {
                    const form = document.getElementById('form-edit-barang-keluar');
                    form.action = '{{ route('barang_keluar.update', ':id') }}'.replace(':id', id);
                    document.getElementById('edit_id_keluar').value = id;
                    document.getElementById('edit_jumlah_keluar').value = jumlah;
                    const dateInputKeluar = document.getElementById('edit_tanggal_keluar');
                    dateInputKeluar.value = tanggal;
                    dateInputKeluar.min   = tanggal;
                    dateInputKeluar.max   = tanggal;
                    document.getElementById('edit_keterangan_keluar').value = keterangan || '';
                    document.getElementById('ac-text-modal-edit-barang-keluar').value = namaBarang || '';
                    document.getElementById('ac-id-modal-edit-barang-keluar').value   = barangId;
                    openModal('modal-edit-barang-keluar');
                }
                </script>
                @endif
            @endif
        </div>
    </div>
</div>

<script>
(function () {
    function initAC(modalId) {
        const wrap = document.getElementById('ac-wrap-' + modalId);
        if (!wrap) return;

        const items  = JSON.parse(wrap.dataset.barang || '[]');
        const text   = document.getElementById('ac-text-' + modalId);
        const hidden = document.getElementById('ac-id-'   + modalId);
        const list   = document.getElementById('ac-list-' + modalId);
        const err    = document.getElementById('ac-err-'  + modalId);

        text.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            hidden.value = '';
            list.innerHTML = '';

            if (!q) { list.classList.add('hidden'); return; }

            const hits = items.filter(i => i.label.toLowerCase().includes(q));
            if (!hits.length) { list.classList.add('hidden'); return; }

            hits.forEach(function (item) {
                const li = document.createElement('li');
                li.textContent = item.label;
                li.className = 'px-4 py-2 text-sm cursor-pointer hover:bg-purple-50';
                li.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    text.value   = item.label;
                    hidden.value = item.id;
                    list.classList.add('hidden');
                    err.classList.add('hidden');
                });
                list.appendChild(li);
            });
            list.classList.remove('hidden');
        });

        text.addEventListener('blur', function () {
            setTimeout(() => list.classList.add('hidden'), 200);
        });

        const form = wrap.closest('form');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (!hidden.value) {
                    e.preventDefault();
                    err.classList.remove('hidden');
                    text.focus();
                }
            });
        }
    }

    ['modal-barang-masuk', 'modal-barang-keluar',
     'modal-edit-barang-masuk', 'modal-edit-barang-keluar'].forEach(initAC);
})();
</script>