@extends('layouts.transaksi')

@section('title', 'Detail Pengadaan')
@section('subtitle', 'Kelola barang dalam pengadaan')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger mb-3">
                {{ session('error') }}
            </div>
        @endif

        <h5 class="mb-2">
            Detail Pengadaan #{{ $idpengadaan }}
            <span class="badge {{ $pengadaan->status == '1' ? 'bg-warning text-dark' : 'bg-success' }}">
                {{ $pengadaan->status == '1' ? 'Berjalan' : 'Selesai' }}
            </span>
        </h5>
        <div class="mb-3 text-muted small">
            Vendor: {{ $pengadaan->nama_vendor }}
        </div>

        {{-- Search + Filter Barang --}}
        <form method="GET" action="{{ route('detail_pengadaan.create', ['idpengadaan' => $idpengadaan]) }}" class="mb-3">
            <div class="row g-2 align-items-end">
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

                <div class="col-md-5">
                    <label class="form-label small">Filter Tabel Detail per Barang</label>
                    <select name="filter_barang" class="form-select form-select-sm">
                        <option value="">-- Semua Barang --</option>
                        @foreach ($barang as $b)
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
                    <a href="{{ route('detail_pengadaan.create', ['idpengadaan' => $idpengadaan]) }}"
                       class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Form Tambah Detail (hanya kalau pengadaan masih berjalan) --}}
        @if($pengadaan->status == '1')
            <form method="POST" action="{{ route('detail_pengadaan.store', ['idpengadaan' => $idpengadaan]) }}" class="mb-4">
                @csrf
                <input type="hidden" name="idpengadaan" value="{{ $idpengadaan }}">

                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label for="idbarang" class="form-label small">Pilih Barang</label>
                        <select name="idbarang" id="idbarang" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->idbarang }}" {{ old('idbarang') == $b->idbarang ? 'selected' : '' }}>
                                    {{ $b->nama }} (Rp{{ number_format($b->harga,0,',','.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('idbarang')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        @if(!empty($searchBarang ?? null))
                            <small class="text-muted">
                                Hasil filter untuk: "<strong>{{ $searchBarang }}</strong>"
                            </small>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <label for="jumlah" class="form-label small">Jumlah</label>
                        <input
                            type="number"
                            name="jumlah"
                            id="jumlah"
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
                        <button type="submit" class="btn btn-success">
                            Tambah Detail
                        </button>
                    </div>
                </div>
            </form>
        @else
            <div class="alert alert-info mb-4">
                Pengadaan ini sudah <strong>selesai</strong>. Detail tidak dapat ditambahkan atau dihapus.
            </div>
        @endif

        {{-- Tabel Detail --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th class="px-3 py-2">Nama Barang</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2">Harga Satuan</th>
                        <th class="px-3 py-2">Jumlah</th>
                        <th class="px-3 py-2">Sub Total</th>
                        <th class="px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $item)
                        <tr>
                            <td class="px-3 py-2 align-middle text-muted">{{ $item->nama_barang }}</td>
                            <td class="px-3 py-2 align-middle">{{ $item->nama_satuan }}</td>
                            <td class="px-3 py-2 align-middle">Rp{{ number_format($item->harga_satuan,0,',','.') }}</td>
                            <td class="px-3 py-2 align-middle">{{ $item->jumlah }}</td>
                            <td class="px-3 py-2 align-middle fw-semibold">Rp{{ number_format($item->sub_total,0,',','.') }}</td>
                            <td class="px-3 py-2 align-middle">
                                @if($pengadaan->status == '1')
                                    <form action="{{ route('detail_pengadaan.destroy', $item->iddetail_pengadaan) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus detail ini?')">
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
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada barang dalam pengadaan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
