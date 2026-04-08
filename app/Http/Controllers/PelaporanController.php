<?php

namespace App\Http\Controllers;

use App\Models\Pelaporan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PelaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelaporans = \App\Models\Pelaporan::where('user_id', auth()->id())
            ->orderBy('lokasi', 'asc')
            ->orderBy('ket', 'asc')
            ->get();

        return view('dashboard', compact('pelaporans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = \App\Models\Kategori::all(); // Ambil data kategori untuk dropdown

        return view('pelaporan.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required', 
            'lokasi' => 'required',
            'ket' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);
        $data = [
            'user_id' => auth()->id(),
            'nis' => auth()->user()->nis,
            'kategori_id' => $request->kategori_id, 
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'status' => 'Proses',
        ];
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads', $nama_foto, 'public');
            $data['foto'] = $path;
        }
        \App\Models\Pelaporan::create($data);

        return redirect()->route('dashboard');
    }
    /**
     * Display the specified resource.
     */
    public function show(pelaporan $pelaporan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(pelaporan $pelaporan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, pelaporan $pelaporan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

}
