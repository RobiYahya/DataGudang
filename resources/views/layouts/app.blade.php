<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Magura')</title>
    <!-- Tailwind CSS Play CDN (dev-only; for production use Vite + npm build) -->
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <!-- Tom Select -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <style>
        * { font-family: 'Poppins', sans-serif; }

        /* ── Tom Select — theme to match project palette ────────── */
        .ts-wrapper { width: 100%; }

        /* Control (visible field — also the search input) */
        .ts-wrapper .ts-control {
            border: 1.5px solid #d1d5db !important;
            border-radius: 0.5rem !important;
            background: #fff !important;
            padding: 0 0.75rem !important;
            min-height: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            box-shadow: none !important;
            font-size: 0.875rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.15s, box-shadow 0.15s;
            cursor: text;
        }
        .ts-wrapper.focus .ts-control {
            border-color: #9333ea !important;
            box-shadow: 0 0 0 3px rgba(147,51,234,.15) !important;
            outline: none !important;
        }
        /* Search / typed input inside the field */
        .ts-wrapper .ts-control > input {
            font-family: 'Poppins', sans-serif !important;
            font-size: 0.875rem !important;
            color: #1f2937 !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            outline: none !important;
            background: transparent !important;
            flex: 1;
            min-width: 2px;
            box-shadow: none !important;
        }
        .ts-wrapper .ts-control > input::placeholder { color: #9ca3af; }
        /* Selected value text (single mode) */
        .ts-wrapper .ts-control .item {
            font-size: 0.875rem;
            color: #1f2937;
            padding: 0;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        /* Multi: hide chips, show count via JS */
        .ts-wrapper.multi .ts-control .item { display: none; }

        /* Dropdown */
        .ts-dropdown {
            border: 1.5px solid #9333ea !important;
            border-radius: 0.5rem !important;
            box-shadow: 0 0 0 3px rgba(147,51,234,.15),
                        0 8px 24px rgba(0,0,0,.1) !important;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            z-index: 99999 !important;
            margin-top: 4px !important;
            background: #fff;
        }
        .ts-dropdown-content { max-height: 200px; overflow-y: auto; padding: 0; }

        /* Options */
        .ts-dropdown .ts-option, .ts-dropdown .option {
            padding: 0.5rem 0.75rem;
            color: #1f2937;
            cursor: pointer;
        }
        .ts-dropdown .ts-option.active, .ts-dropdown .option.active {
            background-color: #9333ea !important;
            color: #fff !important;
        }
        .ts-dropdown .ts-option.selected, .ts-dropdown .option.selected {
            background-color: rgba(147,51,234,.08);
        }
        .ts-dropdown .ts-option.selected.active {
            background-color: #7e22ce !important;
            color: #fff !important;
        }
        .no-results {
            padding: 0.5rem 0.75rem;
            color: #6b7280;
            font-style: italic;
        }

        /* Optgroup label */
        .ts-dropdown .ts-optgroup-header, .ts-dropdown .optgroup-header {
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            padding: 0.5rem 0.75rem 0.25rem;
            pointer-events: none;
            cursor: default;
        }
        .ts-dropdown .optgroup .ts-option { padding-left: 1.25rem; }
    </style>
</head>
<body class="min-h-screen bg-gray-100 overflow-x-hidden">
    <div class="flex">
        <!-- Mobile Header -->
        <div class="lg:hidden fixed top-0 left-0 right-0 bg-purple-600 p-4 z-50 flex items-center justify-between">
            <img src="{{ asset('MAGURA (1).png') }}" alt="Logo" class="h-10 w-auto" draggable="false" style="pointer-events:none;">
            <button onclick="toggleSidebar()" class="text-white p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Sidebar -->
        <div id="mobileSidebar" class="fixed inset-0 z-50 hidden lg:hidden">
            <div class="absolute inset-0 bg-black bg-opacity-50" onclick="toggleSidebar()"></div>
            <div class="absolute left-0 top-0 bottom-0 w-64 bg-purple-600 p-6 transform transition-transform">
                <div class="flex items-center justify-between mb-8">
                    <img src="{{ asset('MAGURA (1).png') }}" alt="Logo" class="h-12 w-auto" draggable="false" style="pointer-events:none;">
                    <button onclick="toggleSidebar()" class="text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                @include('components.sidebar')
            </div>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden lg:flex lg:flex-col w-64 bg-purple-600 h-screen sticky top-0 p-6 overflow-y-auto flex-shrink-0">
            <img src="{{ asset('MAGURA (1).png') }}" alt="Logo" class="h-14 w-auto mb-8" draggable="false" style="pointer-events:none;">
            @include('components.sidebar')
        </div>

        <!-- Main Content -->
        <div class="flex-1 min-w-0 p-6 lg:p-8 pt-20 lg:pt-8 overflow-x-hidden">
            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) { console.error('Modal not found:', modalId); return; }
            modal.classList.remove('hidden');
            modal.style.display = 'flex';

            // Initialize Tom Select for single-select item pickers
            modal.querySelectorAll('.s2-barang').forEach(function(el) {
                if (el.tomselect) { el.tomselect.destroy(); }
                new TomSelect(el, {
                    create: false,
                    allowEmptyOption: false,
                    placeholder: '-- Select Item --',
                    searchField: ['text'],
                    render: {
                        no_results: function(data, escape) {
                            return '<div class="no-results">No results for "' + escape(data.input) + '"</div>';
                        }
                    }
                });
            });

            // Initialize Tom Select for generic selects (category, supplier, etc.)
            modal.querySelectorAll('.ts-select').forEach(function(el) {
                if (el.tomselect) { el.tomselect.destroy(); }
                var placeholder = el.dataset.placeholder || '-- Select --';
                new TomSelect(el, {
                    create: false,
                    allowEmptyOption: false,
                    placeholder: placeholder,
                    searchField: ['text'],
                    render: {
                        no_results: function(data, escape) {
                            return '<div class="no-results">No results for "' + escape(data.input) + '"</div>';
                        }
                    }
                });
            });

            // Initialize Tom Select for multi-select
            modal.querySelectorAll('.s2-multi').forEach(function(el) {
                if (el.tomselect) { el.tomselect.destroy(); }
                var placeholder = el.dataset.placeholder || '-- Select --';
                var ts = new TomSelect(el, {
                    create: false,
                    plugins: ['no_backspace_delete'],
                    placeholder: placeholder,
                    searchField: ['text'],
                    closeAfterSelect: false,
                    render: {
                        no_results: function(data, escape) {
                            return '<div class="no-results">No results found.</div>';
                        }
                    },
                    onChange: function(values) {
                        var count = Array.isArray(values) ? values.length : 0;
                        var ctrl  = ts.control;
                        var hint  = ctrl.querySelector('.ts-count-hint');
                        if (!hint) {
                            hint = document.createElement('span');
                            hint.className = 'ts-count-hint item';
                            ctrl.appendChild(hint);
                        }
                        hint.textContent = count === 0
                            ? placeholder
                            : count + ' item' + (count > 1 ? 's' : '') + ' selected';
                        hint.style.color = count === 0 ? '#9ca3af' : '#1f2937';
                    }
                });
            });
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            // Destroy Tom Select instances to free resources
            modal.querySelectorAll('.s2-barang, .ts-select, .s2-multi').forEach(function(el) {
                if (el.tomselect) { el.tomselect.destroy(); }
            });
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }

        function togglePw(inputId, btn) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.querySelector('svg').innerHTML = isPassword
                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }

        // Close modal when clicking backdrop — guarded against Chrome autofill synthetic clicks
        let _mouseDownOnBackdrop = false;
        document.addEventListener('mousedown', function(e) {
            _mouseDownOnBackdrop = e.target.classList.contains('modal-overlay');
        });
        document.addEventListener('click', function(e) {
            if (_mouseDownOnBackdrop && e.target.classList.contains('modal-overlay')) {
                closeModal(e.target.id);
            }
            _mouseDownOnBackdrop = false;
        });

        // Close modal when pressing Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay:not(.hidden)').forEach(function(m) {
                    m.classList.add('hidden');
                    m.style.display = 'none';
                });
            }
        });

        // ── SweetAlert2 Helpers ───────────────────────────────────────────────

        /**
         * Replace browser confirm() — show SweetAlert2 delete confirmation modal.
         * @param {string} formId   — ID of the delete <form> to submit
         * @param {string} itemName — Name of the item to delete
         * @param {string} itemType — Item type ('Item', 'Category', etc.)
         */
        function confirmDelete(formId, itemName, itemType) {
            Swal.fire({
                title: 'Delete ' + itemType + '?',
                html: 'Are you sure you want to delete <b>' + itemName + '</b>?'
                    + '<br><span style="font-size:0.85rem;color:#6b7280">This action cannot be undone.</span>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        /** Show error popup via SweetAlert2 */
        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message,
                confirmButtonColor: '#9333ea'
            });
        }

        /** Show success toast (top-right, auto-dismiss after 3 s) */
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }

        // Auto-show session flash messages via SweetAlert2
        @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            showSuccess(@json(session('success')));
        });
        @endif
        @if(session('error'))
        document.addEventListener('DOMContentLoaded', function() {
            showError(@json(session('error')));
        });
        @endif

        // ── Validation Error Handler ───────────────────────────────────────────
        // Reopen modal on validation error; otherwise show SweetAlert2 error list
        @if($errors->any())
        @php
            $_modalId   = old('_modal_id');
            $_errorList = $errors->all();
        @endphp
        document.addEventListener('DOMContentLoaded', function() {
            var _modal  = @json($_modalId ?? null);
            var _errors = @json($_errorList);
            if (_modal) {
                openModal(_modal);
            } else if (_errors.length > 0) {
                var html = '<ul style="text-align:left;margin-top:8px">'
                    + _errors.map(function(e){ return '<li style="padding:2px 0">&#8226; ' + e + '</li>'; }).join('')
                    + '</ul>';
                Swal.fire({
                    icon: 'error',
                    title: 'Please fix the following errors:',
                    html: html,
                    confirmButtonColor: '#9333ea',
                    confirmButtonText: 'OK, fix it'
                });
            }
        });
        @endif

        // ── Live Search AJAX ──────────────────────────────────────────────────
        (function () {
            var debounceTimer;

            document.addEventListener('DOMContentLoaded', function () {
                var form = document.querySelector('form[data-live-search]');
                if (!form) return;

                var inputs = form.querySelectorAll('input, select');
                var btn = form.querySelector('button[type="submit"]');
                if (btn) btn.style.display = 'none';

                function doSearch() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(function () {
                        var url = new URL(form.action || window.location.href);
                        url.search = '';
                        new FormData(form).forEach(function (val, key) {
                            if (val.trim() !== '') url.searchParams.set(key, val.trim());
                        });
                        url.searchParams.delete('page');

                        inputs.forEach(function (i) { i.style.opacity = '0.5'; });

                        fetch(url.toString())
                            .then(function (r) { return r.text(); })
                            .then(function (html) {
                                var doc = new DOMParser().parseFromString(html, 'text/html');
                                var newTable = doc.querySelector('.table-container');
                                var curTable = document.querySelector('.table-container');
                                if (newTable && curTable) curTable.innerHTML = newTable.innerHTML;
                                var newNav = doc.querySelector('nav[role="navigation"]');
                                var curNav = document.querySelector('nav[role="navigation"]');
                                if (newNav && curNav) curNav.outerHTML = newNav.outerHTML;
                                else if (curNav && !newNav) curNav.innerHTML = '';
                                history.replaceState(null, '', url.toString());
                            })
                            .catch(function () {})
                            .finally(function () {
                                inputs.forEach(function (i) { i.style.opacity = '1'; });
                            });
                    }, 400);
                }

                inputs.forEach(function (inp) {
                    inp.addEventListener('input', doSearch);
                    inp.addEventListener('change', doSearch);
                });
            });
        })();
    </script>

    {{-- Auto-reopen modal after validation failure + restore edit form action --}}
    @if(old('_modal_id'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof openModal !== 'function') return;

            const modalId = '{{ old("_modal_id") }}';
            const oldId   = '{{ old("id") }}';

            // Restore form action for edit modals so PUT goes to the correct URL
            if (modalId === 'modal-edit-barang-masuk' && oldId) {
                const form = document.getElementById('form-edit-barang-masuk');
                if (form) {
                    form.action = '{{ rtrim(url("admin/barang-masuk"), "/") }}/' + oldId;
                    const hiddenId = document.getElementById('edit_id_masuk');
                    if (hiddenId) hiddenId.value = oldId;
                }
            } else if (modalId === 'modal-edit-barang-keluar' && oldId) {
                const form = document.getElementById('form-edit-barang-keluar');
                if (form) {
                    form.action = '{{ rtrim(url("admin/barang-keluar"), "/") }}/' + oldId;
                    const hiddenId = document.getElementById('edit_id_keluar');
                    if (hiddenId) hiddenId.value = oldId;
                }
            } else if (modalId === 'modal-barang-edit' && oldId) {
                const form = document.getElementById('form-edit-barang');
                if (form) {
                    form.action = '{{ rtrim(url("admin/barang"), "/") }}/' + oldId;
                    // Restore Tom Select dropdowns after TS has initialized
                    const oldKategori = '{{ old("id_kategori") }}';
                    const oldSupplier = '{{ old("id_supplier") }}';
                    setTimeout(function() {
                        const katEl = document.getElementById('edit_kategori_barang');
                        const supEl = document.getElementById('edit_supplier_barang');
                        if (katEl && katEl.tomselect && oldKategori) katEl.tomselect.setValue(oldKategori);
                        if (supEl && supEl.tomselect && oldSupplier) supEl.tomselect.setValue(oldSupplier);
                    }, 50);
                }
            } else if (modalId === 'modal-supplier-edit') {
                const supplierId = '{{ old("supplier_id") }}';
                const form = document.getElementById('form-edit-supplier');
                if (form && supplierId) form.action = '{{ route("supplier.update", ":id") }}'.replace(':id', supplierId);
            } else if (modalId === 'modal-kategori-edit') {
                const kategoriId = '{{ old("kategori_id") }}';
                const form = document.getElementById('form-edit-kategori');
                if (form && kategoriId) form.action = '{{ route("kategori.update", ":id") }}'.replace(':id', kategoriId);
            } else if (modalId === 'modal-user-edit') {
                const userId = '{{ old("user_id") }}';
                const form = document.getElementById('form-edit-user');
                if (form && userId) form.action = '{{ route("users.update", ":id") }}'.replace(':id', userId);
            }

            openModal(modalId);
        });
    </script>
    @endif

</body>
</html>