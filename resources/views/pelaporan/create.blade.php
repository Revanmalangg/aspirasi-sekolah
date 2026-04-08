@extends('layouts.app')

@section('content')
<div style="padding: 20px; font-family: sans-serif;">
    <h3 style="margin-bottom: 15px;">Buat Laporan</h3>

    <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 10px;">
            <label>Jenis Laporan (Kategori)</label><br>
            <select name="kategori_id" style="width: 100%; border: 1px solid #ccc; padding: 5px;" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}">{{ $k->ket_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Lokasi Kejadian</label><br>
            <input type="text" name="lokasi" style="width: 100%; border: 1px solid #ccc; padding: 5px;" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Unggah Foto (Bukti)</label><br>
            <input type="file" name="foto" accept="image/*">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Keterangan Laporan</label><br>
            <textarea name="ket" style="width: 100%; border: 1px solid #ccc; padding: 5px;" rows="3" required></textarea>
        </div>

        <button type="submit" style="background: #333; color: #fff; padding: 8px 20px; border: none; cursor: pointer; border-radius: 3px;">
            Kirim Sekarang
        </button>
    </form>
</div>
@endsection