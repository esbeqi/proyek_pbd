@extends('layouts.master')

@section('title', 'Data Margin Penjualan')

@section('content')
<h4 class="mb-3">Data Margin Penjualan</h4>

<div class="mb-3">
    <a href="?mode=aktif" class="btn btn-sm btn-primary {{ ($mode ?? 'aktif')=='aktif' ? '' : 'opacity-50' }}">Aktif</a>
    <a href="?mode=all"   class="btn btn-sm btn-secondary {{ ($mode ?? '')=='all' ? '' : 'opacity-50' }}">Semua</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            @foreach($data->first() ? array_keys((array)$data->first()) : [] as $col)
                <th>{{ ucfirst(str_replace('_',' ', $col)) }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @forelse($data as $row)
            <tr>
                @foreach((array)$row as $val)
                    <td>{{ $val }}</td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="10" class="text-center">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection