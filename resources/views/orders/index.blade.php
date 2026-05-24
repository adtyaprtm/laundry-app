@extends('layouts.app')

@section('title', 'TRACKING ORDER')

@section('content')
<style>
    .data-table { width: 100%; border-collapse: collapse; font-size: 7px; }
    .data-table th { text-align: left; padding: 8px 10px; background: rgba(0,212,255,0.08); color: #00d4ff; border-bottom: 2px solid #00d4ff; font-size: 6px; }
    .data-table td { padding: 10px; border-bottom: 1px solid rgba(0,212,255,0.1); font-family: 'VT323', monospace; font-size: 15px; }
    .data-table tr:hover td { background: rgba(0,212,255,0.05); }
    .badge { padding: 3px 8px; font-size: 6px; font-family: 'Press Start 2P', monospace; border: 2px solid; display: inline-block; }
    .badge-antrian { background: rgba(255,140,0,0.1); color: #ff8c00; border-color: #ff8c00; }
    .badge-mencuci { background: rgba(0,212,255,0.1); color: #00d4ff; border-color: #00d4ff; }
    .badge-pengeringan { background: rgba(255,215,0,0.1); color: #ffd700; border-color: #ffd700; }
    .badge-setrika { background: rgba(168,85,247,0.1); color: #a855f7; border-color: #a855f7; }
    .badge-selesai { background: rgba(0,255,136,0.1); color: #00ff88; border-color: #00ff88; }
    .badge-diambil { background: rgba(74,85,104,0.1); color: #8892a4; border-color: #8892a4; }
    .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .status-select { background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 14px; padding: 4px 8px; }
</style>

<div class="action-bar">
    <div style="font-family:'VT323',monospace;font-size:18px;color:#8892a4;">
        Total: {{ $orders->count() }} order
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ ORDER BARU</a>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">🔍 SEMUA ORDER</div>
    </div>
    <div class="panel-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>PELANGGAN</th>
                    <th>LAYANAN</th>
                    <th>BERAT</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th>TANGGAL</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="color:#00d4ff;font-family:'Press Start 2P',monospace;font-size:7px;">#{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $order->customer->nama }}</td>
                    <td>{{ $order->service->nama_layanan }}</td>
                    <td>{{ $order->berat_kg }} KG</td>
                    <td style="color:#00ff88;">Rp{{ number_format($order->total_harga) }}</td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($order->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td style="display:flex;gap:6px;">
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" style="display:flex;gap:4px;">
                            @csrf @method('PATCH')
                            <select name="status" class="status-select">
                                <option value="antrian" {{ $order->status == 'antrian' ? 'selected' : '' }}>ANTRIAN</option>
                                <option value="mencuci" {{ $order->status == 'mencuci' ? 'selected' : '' }}>MENCUCI</option>
                                <option value="pengeringan" {{ $order->status == 'pengeringan' ? 'selected' : '' }}>PENGERINGAN</option>
                                <option value="setrika" {{ $order->status == 'setrika' ? 'selected' : '' }}>SETRIKA</option>
                                <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>SELESAI</option>
                                <option value="diambil" {{ $order->status == 'diambil' ? 'selected' : '' }}>DIAMBIL</option>
                            </select>
                            <button type="submit" class="btn btn-success" style="font-size:5px;padding:4px 8px;">OK</button>
                        </form>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus order ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:5px;padding:4px 8px;">HAPUS</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:20px;color:#8892a4;">
                        Belum ada order masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection