<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    // Fungsi internal untuk mengecek apakah user yang login adalah admin
    private function isAdmin()
    {
        if (auth()->user()->level !== 'admin') {
            return false;
        }
        return true;
    }

    // Menampilkan daftar semua kategori
    public function index()
    {
        // Proteksi: Jika bukan admin, tendang ke dashboard dengan pesan error
        if (!$this->isAdmin()) {
            return redirect('/dashboard')->with('error', 'Akses khusus Admin!');
        }

        $kategoris = Kategori::all(); // Mengambil semua data kategori
        return view('kategori.index', compact('kategoris')); // Kirim data ke view
    }

    // Menampilkan form untuk menambah kategori baru
    public function create()
    {
        if (!$this->isAdmin())
            return redirect('/pelaporan')->with('error', 'Akses khusus Admin!');
            
        return view('kategori.create');
    }

    // Menyimpan data kategori baru ke database
    public function store(Request $request)
    {
        if (!$this->isAdmin())
            return redirect('/dashboard')->with('error', 'Akses khusus Admin!');

        // Validasi input: wajib diisi, berupa string, maksimal 255 karakter
        $request->validate([
            'ket_kategori' => 'required|string|max:255',
        ]);

        // Simpan ke tabel kategoris
        Kategori::create([
            'ket_kategori' => $request->ket_kategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dibuat!');
    }

    // Menampilkan form edit berdasarkan ID
    public function edit($id)
    {
        $kategori = \App\Models\Kategori::findOrFail($id); // Cari data, jika tidak ada tampilkan 404
        return view('kategori.edit', compact('kategori'));
    }

    // Memperbarui data kategori yang sudah ada
    public function update(Request $request, $id)
    {
        $request->validate([
            'ket_kategori' => 'required'
        ]);

        $kategori = \App\Models\Kategori::findOrFail($id);
        $kategori->update([
            'ket_kategori' => $request->ket_kategori
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    // Menghapus data kategori
    public function destroy($id)
    {
        if (!$this->isAdmin())
            return redirect('/pelaporan')->with('error', 'Akses Khusus Admin!');

        $kategori = Kategori::findOrFail($id);
        $kategori->delete(); // Hapus data dari database

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}