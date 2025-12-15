@extends('layouts.transaksi')

@section('title', 'Data Penerimaan')
@section('subtitle', 'Daftar semua penerimaan barang')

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

        <h5 class="mb-3">Daftar Penerimaan</h5>

        {{-- Search + Filter Vendor --}}
        <form action="{{ route('penerimaan.index') }}" method="GET" class="mb-3">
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

                {{-- FILTER vendor tabel penerimaan (kanan) --}}
                <div class="col-md-5">
                    <label class="form-label small">Filter Tabel Penerimaan per Vendor</label>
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
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Form Tambah Penerimaan --}}
        <form action="{{ route('penerimaan.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="row g-2 align-items-end">

                <div class="col-md-8">
                    <label class="form-label small">Pilih Pengadaan</label>
                    <select name="idpengadaan" class="form-select" required>
                        <option value="">-- Pilih Pengadaan --</option>
                        @foreach($pengadaan as $p)
                            <option value="{{ $p->idpengadaan }}"
                                {{ old('idpengadaan') == $p->idpengadaan ? 'selected' : '' }}>
                                #{{ $p->idpengadaan }} - {{ $p->nama_vendor }}
                            </option>
                        @endforeach
                    </select>
                    @error('idpengadaan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @if(request('search_vendor'))
                        <small class="text-muted">
                            Dropdown difilter untuk vendor: "<strong>{{ request('search_vendor') }}</strong>"
                        </small>
                    @endif
                </div>

                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-success">
                        + Tambah Penerimaan
                    </button>
                </div>

            </div>
        </form>

        {{-- Tabel Penerimaan --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Vendor</th>
                        <th>Pengadaan</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item->idpenerimaan }}</td>
                            <td>{{ $item->nama_vendor }}</td>
                            <td>#{{ $item->idpengadaan }}</td>
                            <td>{{ $item->username }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                            <td>
                                @if($item->status == '1')
                                    <span class="badge bg-warning text-dark">Draft</span>
                                @else
                                    <span class="badge bg-success">Locked</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('detail_penerimaan.create', $item->idpenerimaan) }}"
                                   class="btn btn-sm btn-primary">
                                    Detail
                                </a>

                                @if($item->status == '1')
                                    <form action="{{ route('penerimaan.lock', $item->idpenerimaan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Kunci penerimaan ini? Setelah dikunci, detail tidak bisa diubah.');">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">
                                            Kunci
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data penerimaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
