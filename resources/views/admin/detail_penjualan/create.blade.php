@extends('layouts.transaksi')

@section('title', 'Detail Penjualan')
@section('subtitle', 'Tambah barang untuk penjualan #'.$idpenjualan)

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        <h5 class="mb-2">
            Detail Penjualan #{{ $idpenjualan }}
        </h5>
        <div class="mb-3 text-muted small">
            Kasir: {{ $penjualan->username }} • Margin: {{ $penjualan->margin_persen }}%
        </div>

        {{-- Search + Filter Barang --}}
        <form action="{{ route('detail_penjualan.create', $idpenjualan) }}" method="GET" class="mb-3">
            <div class="row g-2 align-items-end">
                {{-- SEARCH barang --}}
                <div class="col-md-5">
                    <label class="form-label small">Cari Barang (untuk dropdown)</label>
                    <input
                        type="text"
                        name="search_barang"
                        class="form-control form-control-sm"
                        placeholder="Ketik nama barang..."
                        value="{{ request('search_barang') }}"
                    >
                </div>

                {{-- FILTER tabel per barang --}}
                <div class="col-md-5">
                    <label class="form-label small">Filter Tabel Detail per Barang</label>
                    <select name="filter_barang" class="form-select form-select-sm">
                        <option value="">-- Semua Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->idbarang }}"
                                {{ request('filter_barang') == $b->idbarang ? 'selected' : '' }}>
                                {{ $b->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                        Terapkan
                    </button>
                    <a href="{{ route('detail_penjualan.create', $idpenjualan) }}"
                       class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Form Tambah Detail --}}
        <form action="{{ route('detail_penjualan.store', $idpenjualan) }}" method="POST" class="mb-4">
            @csrf

            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small">Pilih Barang</label>
                    <select name="idbarang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->idbarang }}" {{ old('idbarang') == $b->idbarang ? 'selected' : '' }}>
                                {{ $b->nama }} (Harga dasar: Rp {{ number_format($b->harga,0,',','.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('idbarang')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @if(!empty($searchBarang ?? null))
                        <small class="text-muted">
                            Hasil filter dropdown untuk: "<strong>{{ $searchBarang }}</strong>"
                        </small>
                    @endif
                </div>

                <div class="col-md-3">
                    <label class="form-label small">Jumlah</label>
                    <input
                        type="number"
                        name="jumlah"
                        class="form-control"
                        min="1"
                        value="{{ old('jumlah', 1) }}"
                        required
                    >
                    @error('jumlah')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 d-grid">
                    <button class="btn btn-success">
                        Tambah Detail
                    </button>
                </div>
            </div>
        </form>

        {{-- Tabel Detail Penjualan --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan (Jual)</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($details as $d)
                        <tr>
                            <td>{{ $d->iddetail_penjualan }}</td>
                            <td>{{ $d->nama_barang }}</td>
                            <td>{{ $d->jumlah }}</td>
                            <td>Rp {{ number_format($d->harga_satuan,0,',','.') }}</td>
                            <td>Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada detail.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
