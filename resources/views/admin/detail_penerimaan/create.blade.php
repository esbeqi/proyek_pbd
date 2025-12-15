@extends('layouts.transaksi')

@section('title', 'Detail Penerimaan')
@section('subtitle', 'Tambah barang untuk penerimaan #'.$idpenerimaan)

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
            Detail Penerimaan #{{ $idpenerimaan }}
            <span class="badge {{ $penerimaan->status == '1' ? 'bg-warning text-dark' : 'bg-success' }}">
                {{ $penerimaan->status == '1' ? 'Draft' : 'Locked' }}
            </span>
        </h5>
        <div class="mb-3 text-muted small">
            Pengadaan: #{{ $penerimaan->idpengadaan }} • 
            Vendor: {{ $penerimaan->nama_vendor }}
        </div>

        {{-- Search + Filter Barang --}}
        <form action="{{ route('detail_penerimaan.create', $idpenerimaan) }}" method="GET" class="mb-3">
            <div class="row g-2 align-items-end">
                {{-- SEARCH barang (kiri) --}}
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

                {{-- FILTER tabel detail per barang (kanan) --}}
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
                    <a href="{{ route('detail_penerimaan.create', $idpenerimaan) }}"
                       class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Form Tambah Detail (hanya kalau masih draft) --}}
        @if($penerimaan->status == '1')
            <form action="{{ route('detail_penerimaan.store', $idpenerimaan) }}" method="POST" class="mb-4">
                @csrf

                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small">Pilih Barang</label>
                        <select name="idbarang" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $b)
                                <option value="{{ $b->idbarang }}" {{ old('idbarang') == $b->idbarang ? 'selected' : '' }}>
                                    {{ $b->nama }} (Rp {{ number_format($b->harga,0,',','.') }})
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
                        <label class="form-label small">Jumlah Diterima</label>
                        <input
                            type="number"
                            name="jumlah_terima"
                            class="form-control"
                            min="1"
                            value="{{ old('jumlah_terima', 1) }}"
                            required
                        >
                        @error('jumlah_terima')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 d-grid">
                        <button class="btn btn-success">Tambah</button>
                    </div>
                </div>
            </form>
        @else
            <div class="alert alert-info mb-4">
                Penerimaan ini sudah <strong>locked</strong>. Detail tidak dapat ditambahkan atau dihapus.
            </div>
        @endif

        {{-- Tabel Detail Penerimaan (penerimaan ini saja) --}}
        <h6 class="mb-2">Detail untuk Penerimaan Ini</h6>
        <div class="table-responsive border rounded mb-4">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($details as $d)
                        <tr>
                            <td>{{ $d->iddetail_penerimaan }}</td>
                            <td>{{ $d->nama_barang }}</td>
                            <td>{{ $d->jumlah_terima }}</td>
                            <td>Rp {{ number_format($d->harga_satuan_terima,0,',','.') }}</td>
                            <td>Rp {{ number_format($d->sub_total_terima,0,',','.') }}</td>
                            <td>
                                @if($penerimaan->status == '1')
                                    <form action="{{ route('detail_penerimaan.destroy', $d->iddetail_penerimaan) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus detail?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-link btn-sm text-danger py-0">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada detail.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 🔥 Rekap Pengadaan & Sisa --}}
        <h6 class="mb-2">Rekap Pengadaan & Sisa Barang</h6>
        <p class="small text-muted">
            Tabel ini menampilkan semua barang yang dipesan pada pengadaan #{{ $penerimaan->idpengadaan }},
            jumlah yang sudah diterima (dari semua penerimaan), dan sisa yang belum diterima.
        </p>

        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-warning">
                    <tr>
                        <th class="px-3 py-2">Nama Barang</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2 text-end">Jumlah Dipesan</th>
                        <th class="px-3 py-2 text-end">Sudah Diterima</th>
                        <th class="px-3 py-2 text-end">Sisa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapPengadaan as $r)
                        <tr>
                            <td class="px-3 py-2 align-middle">{{ $r->nama_barang }}</td>
                            <td class="px-3 py-2 align-middle">{{ $r->nama_satuan ?? '-' }}</td>
                            <td class="px-3 py-2 text-end align-middle">{{ $r->jumlah_dipesan }}</td>
                            <td class="px-3 py-2 text-end align-middle">{{ $r->jumlah_sudah_diterima }}</td>
                            <td class="px-3 py-2 text-end align-middle">
                                @if($r->sisa > 0)
                                    <span class="text-danger fw-semibold">{{ $r->sisa }}</span>
                                @else
                                    <span class="text-success fw-semibold">0</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Detail pengadaan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
