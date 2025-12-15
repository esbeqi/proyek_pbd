@extends('layouts.app')

@section('title', 'Tambah Satuan')

@section('content')
<div class="bg-white rounded-xl shadow p-6 w-full max-w-md mx-auto">
    <h2 class="text-lg font-semibold mb-4">Tambah Satuan</h2>

    <form action="{{ route('satuan.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Satuan</label>
            <input type="text" name="nama_satuan" value="{{ old('nama_satuan') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Contoh: Kilogram" required>
            @error('nama_satuan')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('satuan.index') }}" class="px-4 py-2 bg-gray-100 rounded-lg text-gray-700 hover:bg-gray-200">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
        </div>
    </form>
</div>
@endsection