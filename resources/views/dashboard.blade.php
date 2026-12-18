@extends('templates.layoutApp')

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row g-3 mb-4">
                <div class="col-lg-3 col-6">
                    <div class="card text-bg-primary shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="fw-bold mb-0">{{ \App\Models\Product::count() }}</h2>
                                    <p class="mb-0">Total Produk</p>
                                </div>
                                <i class="bi bi-box-seam display-4 opacity-50"></i>
                            </div>
                        </div>
                        <a href="{{ route('products.index') }}" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                            <span>Lihat Detail</span>
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="card text-bg-success shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="fw-bold mb-0">12</h2>
                                    <p class="mb-0">Total Member</p>
                                </div>
                                <i class="bi bi-people display-4 opacity-50"></i>
                            </div>
                        </div>
                        <a href="{{ url('/members') }}" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                            <span>Lihat Detail</span>
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="card text-bg-warning shadow-sm h-100">
                        <div class="card-body text-dark">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="fw-bold mb-0">8</h2>
                                    <p class="mb-0">Kategori Produk</p>
                                </div>
                                <i class="bi bi-tags display-4 opacity-50"></i>
                            </div>
                        </div>
                        <a href="{{ url('/categories') }}" class="card-footer text-dark text-decoration-none d-flex justify-content-between align-items-center">
                            <span>Lihat Detail</span>
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="card text-bg-danger shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="fw-bold mb-0">45</h2>
                                    <p class="mb-0">Transaksi Selesai</p>
                                </div>
                                <i class="bi bi-cart-check display-4 opacity-50"></i>
                            </div>
                        </div>
                        <a href="{{ url('/orders') }}" class="card-footer text-white text-decoration-none d-flex justify-content-between align-items-center">
                            <span>Lihat Detail</span>
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h4 class="card-title fw-bold text-primary mb-2">Selamat Datang di ZieMarket POS</h4>
                    <p class="text-secondary mb-3">Aplikasi Point of Sales modern berbasis Laravel dan template AdminLTE 4. Silakan gunakan menu navigasi di sebelah kiri untuk mengelola master data produk, transaksi, dan laporan.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-box-seam me-1"></i> Buka Manajemen Produk
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
@endsection
