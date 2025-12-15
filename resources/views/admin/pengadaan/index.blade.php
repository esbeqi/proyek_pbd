@extends('layouts.transaksi')

@section('title', 'Transaksi Pengadaan')
@section('subtitle', 'Kelola data pengadaan dan lanjutkan ke detail barang')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-3">
                {{ session('error') }}
            </div>
        @endif

        <h5 class="mb-3">Daftar Pengadaan</h5>

        {{-- Search + Filter Vendor --}}
        <form action="{{ route('pengadaan.index') }}" method="GET" class="mb-3">
            <div class="row g-2 align-items-end">

                {{-- SEARCH vendor (kiri) --}}
                <div class="col-md-5">
                    <label class="form-label small">Cari Vendor (untuk dropdown & filter)</label>
                    <input
                        type="text"
                        name="search_vendor"
                        class="form-control form-control-sm"
                        placeholder="Ketik nama vendor..."
                        value="{{ request('search_vendor') }}"
                    >
                </div>

                {{-- FILTER vendor tabel pengadaan (kanan) --}}
                <div class="col-md-5">
                    <label class="form-label small">Filter Tabel Pengadaan per Vendor</label>
                    <select name="filter_vendor" class="form-select form-select-sm">
                        <option value="">-- Semua Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->idvendor }}"
                                {{ request('filter_vendor') == $v->idvendor ? 'selected' : '' }}>
                                {{ $v->nama_vendor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                        Terapkan
                    </button>
                    <a href="{{ route('pengadaan.index') }}" class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Form Tambah Pengadaan --}}
        <form action="{{ route('pengadaan.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md">
                    <label class="form-label small">Pilih Vendor</label>
                    <select name="idvendor" class="form-select" required>
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->idvendor }}"
                                {{ old('idvendor') == $v->idvendor ? 'selected' : '' }}>
                                {{ $v->nama_vendor }}
                            </option>
                        @endforeach
                    </select>
                    @error('idvendor')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-success">
                        + Tambah Pengadaan
                    </button>
                </div>
            </div>
        </form>

        {{-- Tabel Daftar Pengadaan --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th class="px-3 py-2">ID</th>
                        <th class="px-3 py-2">Vendor</th>
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2 text-end">Total Nilai</th>
                        <th class="px-3 py-2 text-center">Status</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengadaans as $item)
                        <tr>
                            <td class="px-3 py-2 align-middle">{{ $item->idpengadaan }}</td>
                            <td class="px-3 py-2 align-middle">{{ $item->nama_vendor }}</td>
                            <td class="px-3 py-2 align-middle">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                            </td>
                            <td class="px-3 py-2 text-end align-middle">
                                Rp {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-3 py-2 text-center align-middle">
                                @if($item->status == '1')
                                    <span class="badge bg-warning text-dark">Berjalan</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-center align-middle">
                                <a href="{{ route('detail_pengadaan.create', ['idpengadaan' => $item->idpengadaan]) }}"
                                   class="btn btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada pengadaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
