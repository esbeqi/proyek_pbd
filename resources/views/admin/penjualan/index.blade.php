@extends('layouts.transaksi')

@section('title', 'Transaksi Penjualan')
@section('subtitle', 'Kelola data penjualan dan lanjutkan ke detail barang')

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

        <h5 class="mb-3">Daftar Penjualan</h5>

        {{-- Form Tambah Penjualan --}}
        <form action="{{ route('penjualan.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small">Pilih Margin Penjualan</label>
                    <select name="idmargin_penjualan" class="form-select" required>
                        <option value="">-- Pilih Margin --</option>
                        @foreach($marginList as $m)
                            <option value="{{ $m->idmargin_penjualan }}"
                                {{ old('idmargin_penjualan') == $m->idmargin_penjualan ? 'selected' : '' }}>
                                Margin {{ $m->persen }}%
                            </option>
                        @endforeach
                    </select>
                    @error('idmargin_penjualan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-success">
                        + Buat Penjualan
                    </button>
                </div>
            </div>
        </form>

        {{-- Tabel Penjualan --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Margin</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">PPN</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $p)
                        <tr>
                            <td>{{ $p->idpenjualan }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $p->username }}</td>
                            <td>{{ $p->margin_persen }}%</td>
                            <td class="text-end">Rp {{ number_format($p->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($p->ppn ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($p->total_nilai ?? 0, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('detail_penjualan.create', $p->idpenjualan) }}"
                                   class="btn btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
