@extends('layouts.master')

@section('title', 'Data Role')

@section('content')
<h4 class="mb-3">Data Role</h4>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            @foreach($data->first() ? array_keys((array)$data->first()) : [] as $col)
                <th>{{ ucfirst($col) }}</th>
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