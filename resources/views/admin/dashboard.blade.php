@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-0">Dashboard Admin</h3>
            <p class="text-muted small mb-0">Pilih modul untuk mulai bekerja.</p>
        </div>
    </div>

    <div class="row g-4">

        <!-- Master Data -->
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi-people-fill" style="font-size:28px"></i>
                        <div class="ms-3">
                            <h5 class="mb-0">Master Data</h5>
                            <small class="text-muted">Kelola User, Role, Satuan, Vendor, Barang, Margin Penjualan</small>
                        </div>
                    </div>

                    <p class="text-muted">Masuk ke modul Data Master untuk melakukan pengelolaan referensi sistem. Kamu akan langsung diarahkan ke halaman User sebagai entry point.</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('admin.user.index') }}" class="btn btn-primary">
                            Buka Master Data (User)
                        </a>
                        <a href="{{ route('admin.role.index') }}" class="btn btn-outline-secondary">
                            Lihat Role
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi -->
        <div class="col-md-6">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi-cart-plus-fill" style="font-size:28px"></i>
                        <div class="ms-3">
                            <h5 class="mb-0">Modul Transaksi</h5>
                            <small class="text-muted">Kelola Pengadaan, Penerimaan, Penjualan, dan Retur</small>
                        </div>
                    </div>

                    <p class="text-muted">Masuk ke modul Transaksi untuk memulai proses operasional. Kamu akan langsung diarahkan ke Pengadaan sebagai titik awal transaksi.</p>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('pengadaan.index') }}" class="btn btn-success">
                            Buka Modul Transaksi (Pengadaan)
                        </a>
                        <a href="{{ route('laporan.barang') }}" class="btn btn-outline-secondary">
                            Lihat Stok Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
