@extends('layouts.app')

@section('title', 'LAYANAN')

@section('content')
<style>
    .data-table { width: 100%; border-collapse: collapse; font-size: 7px; }
    .data-table th { text-align: left; padding: 8px 10px; background: rgba(0,212,255,0.08); color: #00d4ff; border-bottom: 2px solid #00d4ff; font-size: 6px; }
    .data-table td { padding: 10px; border-bottom: 1px solid rgba(0,212,255,0.1); font-family: 'VT323', monospace; font-size: 16px; }
    .data-table tr:hover td { background: rgba(0,212,255,0.05); }
    .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
</style>

<div class="action-bar">
    <div style="font-family:'VT323',monospace;font-size:18px;color:#8892a4;">
        Total: {{ $services->count() }} layanan
    </div>
    <a href="{{ route('services.create') }}" class="btn btn-primary">+ TAMBAH LAYANAN</a>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">👗 DATA LAYANAN</div>
    </div>
    <div class="panel-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA LAYANAN</th>
                    <th>HARGA/KG</th>
                    <th>ESTIMASI</th>
                    <th>KETERANGAN</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $i => $service)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="color:#00d4ff;">{{ $service->nama_layanan }}</td>
                    <td style="color:#00ff88;">Rp{{ number_format($service->harga_per_kg) }}</td>
                    <td>{{ $service->estimasi_hari }} hari</td>
                    <td>{{ $service->keterangan ?? '-' }}</td>
                    <td style="display:flex;gap:6px;">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-yellow" style="font-size:5px;padding:4px 8px;">EDIT</a>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:5px;padding:4px 8px;">HAPUS</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:20px;color:#8892a4;">
                        Belum ada layanan. Tambah layanan dulu!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection