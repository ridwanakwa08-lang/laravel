@extends('templates.layoutApp')

@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">{{ $title }}</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item">{{ $category }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-body-secondary d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">
                        <i class="bi {{ $icon }} me-2 text-primary"></i> Data {{ $title }}
                    </h5>
                    <div class="card-tools">
                        <span class="badge text-bg-primary">Modul Aktif</span>
                    </div>
                </div>
                <div class="card-body p-4 text-center py-5">
                    <div class="mb-3">
                        <i class="bi {{ $icon }} display-1 text-secondary opacity-50"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Halaman {{ $title }}</h4>
                    <p class="text-secondary max-w-md mx-auto mb-4" style="max-width: 500px;">
                        Anda sedang berada di halaman <strong>{{ $title }}</strong> (Kategori: <em>{{ $category }}</em>). 
                        Modul ini telah siap dan dapat dikembangkan lebih lanjut dengan tabel data atau form transaksi.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm me-2">
                        <i class="bi bi-box-seam me-1"></i> Buka Data Produk
                    </a>
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
@endsection
