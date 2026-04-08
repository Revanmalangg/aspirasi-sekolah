@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Manajemen Kategori</h3>

                <form action="{{ route('kategori.store') }}" method="POST" class="mb-6 flex gap-2">
                    @csrf
                    <input type="text" name="ket_kategori" placeholder="Nama Kategori Baru..."
                        class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                        + Tambah
                    </button>
                </form>

                <table class="w-full border-collapse border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2 text-left w-16">No</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Nama Kategori</th>
                            <th class="border border-gray-300 px-4 py-2 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $key => $k)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">{{ $key + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $k->ket_kategori }}</td>

                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('kategori.edit', $k->id) }}"
                                            class="text-blue-600 hover:text-blue-900 font-medium">Edit</a>

                                        <form action="{{ route('kategori.destroy', $k->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-gray-500">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection