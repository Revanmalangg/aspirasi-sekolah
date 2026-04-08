<?php

namespace App\Http\Controllers;

use App\Models\Pelaporan;
use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pelaporans = Pelaporan::with('user', 'kategori')->latest()->get();
        return view('aspirasi.index', compact('pelaporans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelaporan_id' => 'required',
            'feedback' => 'required|string',
        ]);

        $pelaporan = Pelaporan::findOrFail($request->pelaporan_id);

        Aspirasi::updateOrCreate(
            ['id' => $pelaporan->id], 
            [
                'feedback' => $request->feedback,
                'kategori_id' => $pelaporan->kategori_id,
            ]
        );

        $pelaporan->update(['status' => 'Selesai']);

        return redirect()->route('aspirasi.index')->with('success', 'Feedback berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pelaporan = \App\Models\Pelaporan::with('user')->findOrFail($id);
        return view('aspirasi.show', compact('pelaporan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspirasi $aspirasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aspirasi $aspirasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aspirasi $aspirasi)
    {
        //
    }
}
