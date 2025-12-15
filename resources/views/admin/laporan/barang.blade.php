@extends('layouts.transaksi')

@section('title', 'Laporan Stok Barang')
@section('subtitle', 'Ringkasan stok akhir dan nilai persediaan per barang')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">

        <h5 class="mb-3">Laporan Stok Barang</h5>

        {{-- Filter & Search --}}
        <form action="{{ route('laporan.barang') }}" method="GET" class="mb-3">
            <div class="row g-2 align-items-end">

                {{-- SEARCH nama barang --}}
                <div class="col-md-6">
                    <label class="form-label small">Cari Nama Barang</label>
                    <input
                        type="text"
                        name="search_barang"
                        class="form-control form-control-sm"
                        placeholder="Ketik nama barang..."
                        value="{{ request('search_barang') }}"
                    >
                </div>

                {{-- FILTER status barang --}}
                <div class="col-md-4">
                    <label class="form-label small">Status Barang</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="aktif" {{ (request('status', 'aktif') == 'aktif') ? 'selected' : '' }}>
                            Hanya Barang Aktif
                        </option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>
                            Hanya Barang Nonaktif
                        </option>
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                            Semua (Aktif & Nonaktif)
                        </option>
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                        Terapkan
                    </button>
                    <a href="{{ route('laporan.barang') }}" class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Tabel Laporan Stok --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th class="px-3 py-2">ID Barang</th>
                        <th class="px-3 py-2">Nama Barang</th>
                        <th class="px-3 py-2">Satuan</th>
                        <th class="px-3 py-2 text-end">Harga Satuan</th>
                        <th class="px-3 py-2 text-end">Stok Akhir</th>
                        <th class="px-3 py-2 text-end">Nilai Persediaan</th>
                        <th class="px-3 py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td class="px-3 py-2 align-middle">{{ $row->idbarang }}</td>
                            <td class="px-3 py-2 align-middle">{{ $row->nama }}</td>
                            <td class="px-3 py-2 align-middle">{{ $row->nama_satuan ?? '-' }}</td>
                            <td class="px-3 py-2 text-end align-middle">
                                Rp {{ number_format($row->harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2 text-end align-middle">
                                {{ $row->stock_akhir }}
                            </td>
                            <td class="px-3 py-2 text-end align-middle fw-semibold">
                                Rp {{ number_format($row->nilai_persediaan ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2 text-center align-middle">
                                @if($row->status == '1')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
