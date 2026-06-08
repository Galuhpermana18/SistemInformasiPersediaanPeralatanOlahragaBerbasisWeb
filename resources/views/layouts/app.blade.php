<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        html, body { max-width: 100%; overflow-x: hidden; }
        body { background: #f8f9fa; color: #212529; }
        .sidebar { width: 250px; background: #ffffff; border-right: 1px solid #dee2e6; }
        .sidebar .brand-title, .sidebar .offcanvas-title { color: #212529; }
        .sidebar .brand-subtitle { color: #6c757d; }
        .sidebar .nav-link { color: #495057; border-radius: 6px; margin-bottom: 2px; padding: .65rem .75rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #0d6efd; background: #eef5ff; }
        .sidebar .nav-section { color: #6c757d; font-size: .76rem; font-weight: 700; margin: 18px 0 6px; text-transform: uppercase; }
        .main-shell { min-height: 100vh; width: 100%; }
        .content-wrap { min-width: 0; width: 100%; }
        .navbar .container-fluid { min-width: 0; gap: .75rem; }
        .navbar form { flex-shrink: 0; }
        .metric-card, .table-card { border: 1px solid #dee2e6; border-radius: 8px; box-shadow: none; overflow: hidden; }
        .page-title { font-size: 1.35rem; font-weight: 700; margin: 0; }
        .product-thumb { width: 54px; height: 54px; object-fit: cover; border-radius: 8px; background: #e9eef6; }
        .description-cell { max-width: 420px; white-space: normal; }
        .action-cell { width: 96px; white-space: nowrap; }
        .stock-history-table { font-size: .92rem; min-width: 1040px; }
        .stock-history-table th, .stock-history-table td { padding: .55rem .5rem; }
        .stock-history-table th:nth-child(2), .stock-history-table td:nth-child(2) { min-width: 170px; }
        .stock-history-table th:nth-child(8), .stock-history-table td:nth-child(8) { min-width: 120px; }
        .stock-history-table th:last-child, .stock-history-table td:last-child { min-width: 190px; white-space: normal; }
        .stock-form-grid { display: grid; grid-template-columns: minmax(220px, 1.4fr) minmax(150px, .8fr) minmax(120px, .65fr) minmax(170px, .8fr) minmax(220px, 1.2fr); gap: 1rem; align-items: end; }
        .stock-form-actions { display: flex; justify-content: flex-end; margin-top: 1rem; }
        .dt-buttons { display: flex; flex-wrap: wrap; gap: .5rem; }
        .dt-buttons .btn.export-btn {
            background: #fff;
            border: 1px solid #0d6efd;
            border-radius: 6px;
            color: #0d6efd;
            font-size: .875rem;
            font-weight: 500;
            padding: .375rem .75rem;
        }
        .dt-buttons .btn.export-btn:hover,
        .dt-buttons .btn.export-btn:focus {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
        }
        @media (min-width: 992px) {
            .content-wrap { margin-left: 250px; width: calc(100% - 250px); }
            .sidebar-fixed { position: fixed; inset: 0 auto 0 0; }
        }
        @media (max-width: 1399.98px) {
            .stock-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 767.98px) {
            .stock-form-grid { grid-template-columns: 1fr; }
            .stock-form-actions .btn { width: 100%; }
        }
        @media print {
            .no-print, .sidebar, .sidebar-fixed, .navbar { display: none !important; }
            .content-wrap { margin: 0 !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
@php
    // Mengambil role user login untuk menentukan menu yang boleh tampil.
    $role = auth()->user()->role ?? null;

    // Struktur menu sidebar. Key "show" menentukan menu tampil untuk role tertentu.
    $nav = [
        [
            'section' => 'Utama',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => 'dashboard', 'show' => true],
            ],
        ],
        [
            'section' => 'Master Data',
            'items' => [
                // Kategori dan manajemen user hanya untuk admin.
                ['label' => 'Kategori Produk', 'icon' => 'bi-tags', 'route' => 'categories.index', 'show' => $role === 'admin'],
                // Daftar produk boleh dilihat semua role yang sudah login.
                ['label' => 'Daftar Produk', 'icon' => 'bi-box-seam', 'route' => 'products.index', 'show' => true],
                ['label' => 'Manajemen User', 'icon' => 'bi-people', 'route' => 'users.index', 'show' => $role === 'admin'],
            ],
        ],
        [
            'section' => 'Persediaan',
            'items' => [
                // Transaksi stok hanya untuk admin dan staff.
                ['label' => 'Transaksi Stok', 'icon' => 'bi-arrow-left-right', 'route' => 'stock.index', 'show' => in_array($role, ['admin', 'staff'], true)],
                // Laporan stok hanya untuk admin dan owner.
                ['label' => 'Laporan Stok', 'icon' => 'bi-clipboard-data', 'route' => 'reports.index', 'show' => in_array($role, ['admin', 'owner'], true)],
            ],
        ],
    ];
@endphp

<aside class="sidebar sidebar-fixed d-none d-lg-flex flex-column p-3">
    @include('layouts.sidebar', ['nav' => $nav])
</aside>

<div class="main-shell d-flex">
    <div class="content-wrap">
        <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top no-print">
            <div class="container-fluid">
                <button class="btn btn-outline-primary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-semibold">@yield('title', 'Dashboard')</div>
                    <small class="text-muted text-capitalize">{{ $role }}</small>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                </form>
            </div>
        </nav>

        <div class="offcanvas offcanvas-start sidebar no-print" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-3">
                @include('layouts.sidebar', ['nav' => $nav])
            </div>
        </div>

        <main class="container-fluid p-3 p-md-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger no-print">
                    <strong>Periksa kembali input:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script>
    $(function () {
        // DataTables standar untuk tabel master data.
        $('.datatable').DataTable({
            responsive: true,
            pageLength: 10,
            language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } }
        });

        // DataTables riwayat transaksi: data terbaru tampil di atas dan tabel bisa scroll horizontal.
        $('.datatable-latest').DataTable({
            responsive: false,
            scrollX: true,
            pageLength: 10,
            order: [[0, 'desc']],
            language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } }
        });

        // DataTables laporan: memiliki tombol export Copy Clipboard, CSV, dan PDF.
        $('.datatable-export').DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']],
            dom: "<'row align-items-center mb-3'<'col-md-6 d-flex flex-wrap gap-2'B><'col-md-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row align-items-center mt-3'<'col-md-6'i><'col-md-6'p>>",
            buttons: {
                dom: {
                    button: {
                        className: 'btn btn-sm export-btn'
                    }
                },
                buttons: [
                    {
                        // Menyalin data tabel yang terlihat ke clipboard.
                        extend: 'copy',
                        text: '<i class="bi bi-clipboard me-1"></i> Copy Clipboard',
                        exportOptions: { columns: ':visible', stripHtml: true }
                    },
                    {
                        // Mengunduh data tabel yang terlihat dalam format CSV.
                        extend: 'csv',
                        text: '<i class="bi bi-filetype-csv me-1"></i> CSV',
                        exportOptions: { columns: ':visible', stripHtml: true }
                    },
                    {
                        // Mengunduh data tabel yang terlihat dalam format PDF landscape A4.
                        extend: 'pdfHtml5',
                        text: '<i class="bi bi-file-earmark-pdf me-1"></i> PDF',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: { columns: ':visible', stripHtml: true }
                    }
                ]
            },
            language: { search: 'Cari:', info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } }
        });
    });
</script>
@stack('scripts')
</body>
</html>
