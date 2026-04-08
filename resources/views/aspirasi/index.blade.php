@extends('layouts.app')

@section('content')
<div style="padding: 20px; font-family: sans-serif;">
    <h2 style="margin-bottom: 20px; font-size: 1.5rem; color: #333;">Moderasi Laporan Masuk</h2>

    <table style="width: 100%; border-collapse: collapse; background: white; font-size: 14px;">
        <thead>
            <tr style="border-bottom: 2px solid #333; text-align: left;">
                <th style="padding: 12px;">Data Siswa</th>
                <th style="padding: 12px;">Isi Laporan</th>
                <th style="padding: 12px; width: 30%;">Tanggapan Admin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pelaporans as $p)
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 12px; vertical-align: top;">
                    <strong>{{ $p->user->name }}</strong><br>
                    <small style="color: #666;">NIS: {{ $p->nis }}</small>
                </td>
                <td style="padding: 12px; vertical-align: top;">
                    <span style="display: inline-block; background: #f0f0f0; padding: 2px 6px; border-radius: 3px; margin-bottom: 5px;">
                        {{ $p->lokasi }}
                    </span><br>
                    {{ $p->ket }}
                </td>
                <td style="padding: 12px; vertical-align: top;">
                    @if($p->status != 'Selesai')
                        <form action="{{ route('aspirasi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="pelaporan_id" value="{{ $p->id }}">
                            <textarea name="feedback" 
                                      style="width: 100%; border: 1px solid #ccc; padding: 5px; border-radius: 4px; font-family: inherit;" 
                                      placeholder="Tulis pesan..." required></textarea>
                            <button type="submit" 
                                    style="margin-top: 5px; background: #333; color: white; border: none; padding: 5px 12px; border-radius: 3px; cursor: pointer; font-size: 12px;">
                                Kirim Tanggapan
                            </button>
                        </form>
                    @else
                        <div style="color: #12be3a; font-weight: bold;">
                             Laporan Selesai
                        </div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection