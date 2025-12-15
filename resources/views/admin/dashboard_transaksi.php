@extends('layouts.transaksi')

@section('title', 'Dashboard Transaksi')
@section('subtitle', 'Ringkasan transaksi pengadaan, penerimaan, dan penjualan')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">
        <h5 class="mb-3">Dashboard Transaksi</h5>
        <p class="text-muted mb-0">
            Halaman ini bisa kamu isi ringkasan pengadaan, penerimaan, dan penjualan.
        </p>
        <p class="text-muted mb-0">
            Misalnya: total nilai pengadaan hari ini, total penjualan, 5 barang paling laku, dll.
        </p>
    </div>
</div>
@endsection
