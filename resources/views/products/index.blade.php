@extends('templates.layoutApp')

@push('style')
    <!-- Tabulator CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.3.0/dist/css/tabulator_bootstrap5.min.css" crossorigin="anonymous">
    <style>
        /* Card Container Dark Theme */
        .card.dark-theme-card {
            background-color: #1a1d20 !important;
            border: 1px solid #2d3238 !important;
            border-radius: 8px;
            overflow: hidden;
        }

        .card-header-products {
            background-color: #121416 !important;
            color: #ffffff !important;
            border-bottom: 1px solid #2d3238 !important;
            padding: 12px 18px;
        }
        .card-header-products .card-title {
            color: #ffffff !important;
            font-size: 1.1rem;
            font-weight: 600;
        }

        /* Tabulator Main Container */
        .tabulator {
            background-color: #121416 !important;
            color: #f1f3f5 !important;
            border: 1px solid #2d3238 !important;
            font-size: 0.9rem;
        }

        /* Table Header */
        .tabulator .tabulator-header {
            background-color: #121416 !important;
            color: #ffffff !important;
            border-bottom: 2px solid #3d444d !important;
            font-weight: 600;
        }

        .tabulator .tabulator-header .tabulator-col {
            background-color: #121416 !important;
            color: #ffffff !important;
            border-right: 1px solid #2d3238 !important;
        }

        .tabulator .tabulator-header .tabulator-col:hover {
            background-color: #1c2024 !important;
            color: #ffffff !important;
        }

        .tabulator .tabulator-header .tabulator-col .tabulator-col-content .tabulator-arrow {
            border-top-color: #adb5bd !important;
            border-bottom-color: #adb5bd !important;
        }

        /* Table Rows (Dark Gray Alternating) */
        .tabulator .tabulator-tableholder .tabulator-table {
            background-color: #181b1e !important;
            color: #f1f3f5 !important;
        }

        .tabulator .tabulator-row {
            background-color: #181b1e !important;
            color: #f1f3f5 !important;
            border-bottom: 1px solid #282c32 !important;
            min-height: 48px;
            transition: background-color 0.15s ease-in-out;
        }

        /* Alternating row color */
        .tabulator .tabulator-row:nth-child(even),
        .tabulator .tabulator-row.tabulator-row-even {
            background-color: #1f2327 !important;
            color: #f1f3f5 !important;
        }

        /* Hover Effect */
        .tabulator .tabulator-row:hover {
            background-color: #2b3137 !important;
            color: #ffffff !important;
        }

        .tabulator .tabulator-row .tabulator-cell {
            border-right: 1px solid #282c32 !important;
            padding: 10px 8px !important;
            display: inline-flex;
            align-items: center;
        }

        /* Tabulator Footer / Pagination Dark Theme */
        .tabulator .tabulator-footer {
            background-color: #121416 !important;
            color: #ced4da !important;
            border-top: 1px solid #2d3238 !important;
            padding: 8px 12px !important;
        }

        .tabulator .tabulator-footer .tabulator-paginator {
            color: #ced4da !important;
        }

        .tabulator .tabulator-footer .tabulator-page {
            background-color: #212529 !important;
            color: #e9ecef !important;
            border: 1px solid #3d444d !important;
            border-radius: 4px !important;
            margin: 0 3px !important;
            padding: 4px 10px !important;
            transition: all 0.15s ease;
        }

        .tabulator .tabulator-footer .tabulator-page:hover {
            background-color: #343a40 !important;
            color: #ffffff !important;
            border-color: #495057 !important;
        }

        .tabulator .tabulator-footer .tabulator-page.active {
            background-color: #0d6efd !important;
            color: #ffffff !important;
            border-color: #0d6efd !important;
        }

        .tabulator .tabulator-footer select {
            background-color: #212529 !important;
            color: #e9ecef !important;
            border: 1px solid #3d444d !important;
            border-radius: 4px !important;
            padding: 3px 8px !important;
        }

        .tabulator .tabulator-placeholder {
            background-color: #121416 !important;
        }
        .tabulator .tabulator-placeholder span {
            color: #adb5bd !important;
        }

        /* Preserving Action Button Vibrancy */
        .tabulator .btn-warning {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #000000 !important;
            font-weight: 500;
        }
        .tabulator .btn-warning:hover {
            background-color: #ffca2c !important;
            border-color: #ffc720 !important;
            color: #000000 !important;
        }

        .tabulator .btn-danger {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
        }
        .tabulator .btn-danger:hover {
            background-color: #bb2d3b !important;
            border-color: #b02a37 !important;
        }
    </style>
@endpush

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Data Produk</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Home</a></li>
                        <li class="breadcrumb-item">Master Data</li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm dark-theme-card">
                        <div class="card-header card-header-products d-flex align-items-center justify-content-between">
                            <h3 class="card-title mb-0">
                                <i class="bi bi-box-seam me-2"></i>Daftar Produk
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahProduct" onclick="var m = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTambahProduct')); m.show();">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Product
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div id="products-table"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!--end::App Content-->
@endsection

@section('modal')
    {{-- Include Modals --}}
    @include('products.modal')
@endsection

@push('script')
    <!-- Tabulator JS -->
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.3.0/dist/js/tabulator.min.js" crossorigin="anonymous"></script>

    <script>
        // Initialize Tabulator
        var table = new Tabulator("#products-table", {
            ajaxURL: "{{ route('products.apiData') }}",
            layout: "fitColumns",
            responsiveLayout: "hide",
            pagination: true,
            paginationSize: 10,
            paginationSizeSelector: [5, 10, 20, 50],
            movableColumns: true,
            columns: [
                {title: "No", formatter: "rownum", hozAlign: "center", width: 60, headerSort: false},
                {
                    title: "Gambar",
                    field: "image",
                    hozAlign: "center",
                    width: 100,
                    headerSort: false,
                    formatter: function(cell) {
                        var val = cell.getValue();
                        if (!val) return '<span class="text-secondary">-</span>';
                        var src = val.startsWith('http') ? val : '/storage/' + val;
                        return '<img src="' + src + '" alt="product" style="width:50px;height:50px;object-fit:cover;border-radius:4px;" onerror="this.onerror=null;this.src=\'https://placehold.co/150x150/212529/ffffff?text=No+Image\';">';
                    }
                },
                {title: "Nama Produk", field: "name", sorter: "string", minWidth: 150},
                {title: "Deskripsi", field: "description", sorter: "string", minWidth: 200,
                    formatter: function(cell) {
                        var val = cell.getValue() || '';
                        return val.length > 60 ? val.substring(0, 60) + '...' : val;
                    }
                },
                {
                    title: "Harga",
                    field: "price",
                    sorter: "number",
                    hozAlign: "right",
                    formatter: function(cell) {
                        var val = parseFloat(cell.getValue()) || 0;
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                },
                {title: "Stok", field: "stock", sorter: "number", hozAlign: "center"},
                {
                    title: "Aksi",
                    field: "id",
                    hozAlign: "center",
                    headerSort: false,
                    minWidth: 150,
                    formatter: function(cell) {
                        var id = cell.getValue();
                        var row = cell.getRow().getData();
                        return `
                            <button class="btn btn-warning btn-sm me-1" onclick="editProduct(${id})" title="Edit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <form action="/products/${id}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        `;
                    }
                }
            ]
        });

        // Edit product — load data into modal
        function editProduct(id) {
            fetch('/products/' + id + '/edit')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('editProductId').value = data.id;
                    document.getElementById('editName').value = data.name;
                    document.getElementById('editDescription').value = data.description || '';
                    document.getElementById('editPrice').value = data.price;
                    document.getElementById('editStock').value = data.stock;
                    document.getElementById('editForm').action = '/products/' + data.id;

                    // Show image preview if exists
                    var preview = document.getElementById('editImagePreview');
                    if (data.image) {
                        var src = data.image.startsWith('http') ? data.image : '/storage/' + data.image;
                        preview.src = src;
                        preview.style.display = 'block';
                    } else {
                        preview.style.display = 'none';
                    }

                    var modal = new bootstrap.Modal(document.getElementById('modalEditProduct'));
                    modal.show();
                });
        }
    </script>
@endpush
