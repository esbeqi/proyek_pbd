@extends('layouts.transaksi')

@section('title', 'Data Detail Penerimaan')
@section('subtitle', 'Daftar seluruh detail penerimaan barang')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body">

        {{-- Jika pemanggilan per penerimaan, tampilkan konteks --}}
        @if(!empty($filter_penerimaan))
            <div class="mb-3">
                <strong>Detail untuk Penerimaan:</strong> #{{ $filter_penerimaan }}
                <a href="{{ route('detail_penerimaan.index') }}" class="btn btn-sm btn-light ms-3">Tampilkan semua</a>
            </div>
        @endif

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-0">Daftar Detail Penerimaan</h5>
                <small class="text-muted">Menampilkan seluruh data detail penerimaan barang dari setiap transaksi.</small>
            </div>

            <a href="{{ route('detail_penerimaan.create') }}" class="btn btn-success btn-sm">
               + Tambah Penerimaan
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        {{-- Tabel --}}
        <div class="table-responsive border rounded">
            <table class="table table-sm mb-0">
                <thead class="table-success">
                    <tr>
                        <th class="px-3 py-2">ID</th>
                        <th class="px-3 py-2">ID Penerimaan</th>
                        <th class="px-3 py-2">Nama Barang</th>
                        <th class="px-3 py-2">Jumlah Diterima</th>
                        <th class="px-3 py-2">Harga Satuan</th>
                        <th class="px-3 py-2">Subtotal</th>
                        <th class="px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($detail as $item)
                        <tr>
                            <td class="px-3 py-2 align-middle">{{ $item->iddetail_penerimaan }}</td>
                            <td class="px-3 py-2 align-middle">{{ $item->idpenerimaan }}</td>
                            <td class="px-3 py-2 align-middle fw-medium">{{ $item->nama_barang }}</td>
                            <td class="px-3 py-2 align-middle">{{ $item->jumlah_terima }}</td>
                            <td class="px-3 py-2 align-middle">Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 align-middle">Rp {{ number_format($item->sub_total_terima, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 align-middle">
                                <form action="{{ route('detail_penerimaan.destroy', $item->iddetail_penerimaan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger py-0">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data detail penerimaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
