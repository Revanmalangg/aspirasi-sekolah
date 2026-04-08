@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h3 class="font-bold text-lg mb-4">Edit Kategori</h3>

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label>Nama Kategori</label>
                    <input type="text" name="ket_kategori" value="{{ $kategori->ket_kategori }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                    <a href="{{ route('kategori.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection