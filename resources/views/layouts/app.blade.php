<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Magura')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <!-- jQuery (required by Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        * { font-family: 'Poppins', sans-serif; }

        /* ── Select2 styled to match form-input ─────────────────── */
        .select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            padding: 0 0.5rem;
            background-color: #fff;
        }
        .select2-container--default .select2-selection--single
            .select2-selection__rendered {
            line-height: normal;
            padding: 0 0.25rem;
            color: #1f2937;
            font-size: 0.875rem;
        }
        .select2-container--default .select2-selection--single
            .select2-selection__placeholder { color: #9ca3af; }
        .select2-container--default .select2-selection--single
            .select2-selection__arrow { height: 42px; right: 8px; }
        .select2-container--default.select2-container--open
            .select2-selection--single {
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147,51,234,.15);
            outline: none;
        }
        .select2-dropdown {
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,.1);
            font-size: 0.875rem;
            z-index: 9999;
        }
        .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.375rem 0.5rem;
            font-size: 0.875rem;
        }
        .select2-search--dropdown .select2-search__field:focus {
            outline: none;
            border-color: #9333ea;
        }
        .select2-container--default
            .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #9333ea;
        }
        .select2-container--default .select2-results__option {
            padding: 0.5rem 0.75rem;
        }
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
            // Initialize Select2 for item pickers inside this modal
            if (window.jQuery) {
                var $modal = jQuery('#' + modalId);
                $modal.find('.s2-barang').each(function () {
                    if (jQuery(this).data('select2')) {
                        jQuery(this).select2('destroy');
                    }
                    jQuery(this).select2({
                        dropdownParent: $modal,
                        placeholder: '-- Select Item --',
                        width: '100%'
                    });
                });
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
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

        // Close modal when clicking backdrop
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal-overlay')) {
                e.target.classList.add('hidden');
                e.target.style.display = 'none';
            }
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
</body>
</html>