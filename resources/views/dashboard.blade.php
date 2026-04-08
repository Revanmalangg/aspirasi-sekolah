@extends('layouts.app')

@section('content')
    <div style="padding: 20px; font-family: sans-serif;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 1.5rem; color: #333;">Data Pelaporan</h2>
            <a href="{{ route('pelaporan.create') }}"
                style="background: #2d3748; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-size: 14px;">
                + Tambah Laporan
            </a>
        </div>

        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="border-bottom: 2px solid #edf2f7; text-align: left;">
                    <th style="padding: 12px; color: #4a5568; width: 80px;">Foto</th>
                    <th style="padding: 12px; color: #4a5568;">Lokasi</th>
                    <th style="padding: 12px; color: #4a5568;">Keterangan</th>
                    <th style="padding: 12px; color: #4a5568;">Status</th>
                    <th style="padding: 12px; color: #4a5568;">Tanggapan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelaporans as $p)
                    <tr style="border-bottom: 1px solid #edf2f7;">
                        <td style="padding: 12px;">
                            @if($p->foto)
    <img src="/storage/{{ $p->foto }}" 
         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
@else
    <div style="width: 60px; height: 60px; background: #f7fafc; border: 1px dashed #cbd5e0; display: flex; align-items: center; justify-content: center; color: #a0aec0; font-size: 10px; border-radius: 4px;">
        No Image
    </div>
@endif
                        </td>

                        <td style="padding: 12px; vertical-align: top;">{{ $p->lokasi }}</td>
                        <td style="padding: 12px; font-size: 14px; vertical-align: top;">{{ $p->ket }}</td>
                        <td style="padding: 12px; vertical-align: top;">
                            <small
                                style="font-weight: bold; text-transform: uppercase; color: {{ $p->status == 'Selesai' ? '#38a169' : '#e53e3e' }}">
                                {{ $p->status }}
                            </small>
                        </td>
                        <td style="padding: 12px; font-style: italic; color: #718096; font-size: 13px; vertical-align: top;">
                            {{ $p->aspirasi->feedback ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #a0aec0;">Belum ada data laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection