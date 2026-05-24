@extends('layouts.app')

@section('title', 'PELANGGAN')

@section('content')
<style>
    .data-table { width: 100%; border-collapse: collapse; font-size: 7px; }
    .data-table th { text-align: left; padding: 8px 10px; background: rgba(0,212,255,0.08); color: #00d4ff; border-bottom: 2px solid #00d4ff; font-size: 6px; }
    .data-table td { padding: 10px; border-bottom: 1px solid rgba(0,212,255,0.1); font-family: 'VT323', monospace; font-size: 16px; }
    .data-table tr:hover td { background: rgba(0,212,255,0.05); }
    .badge { padding: 3px 8px; font-size: 6px; font-family: 'Press Start 2P', monospace; border: 2px solid; display: inline-block; }
    .badge-gold { background: rgba(255,215,0,0.1); color: #ffd700; border-color: #ffd700; }
    .badge-silver { background: rgba(192,192,192,0.1); color: #c0c0c0; border-color: #c0c0c0; }
    .badge-bronze { background: rgba(205,127,50,0.1); color: #cd7f32; border-color: #cd7f32; }
    .action-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
</style>

<div class="action-bar">
    <div style="font-family:'VT323',monospace;font-size:18px;color:#8892a4;">
        Total: {{ $customers->count() }} pelanggan
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ TAMBAH PELANGGAN</a>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">👤 DATA PELANGGAN</div>
    </div>
    <div class="panel-body" style="padding:0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA</th>
                    <th>NO HP</th>
                    <th>ALAMAT</th>
                    <th>MEMBER</th>
                    <th>TOTAL ORDER</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $i => $customer)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $customer->nama }}</td>
                    <td>{{ $customer->no_hp }}</td>
                    <td>{{ $customer->alamat ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $customer->member }}">
                            {{ strtoupper($customer->member) }}
                        </span>
                    </td>
                    <td>{{ $customer->orders_count }} order</td>
                    <td style="display:flex;gap:6px;">
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-yellow" style="font-size:5px;padding:4px 8px;">EDIT</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:5px;padding:4px 8px;">HAPUS</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:20px;color:#8892a4;">
                        Belum ada pelanggan. Tambah pelanggan baru!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection