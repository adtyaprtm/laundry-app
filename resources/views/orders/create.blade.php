@extends('layouts.app')

@section('title', 'ORDER BARU')

@section('content')
<style>
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 7px; color: #00d4ff; margin-bottom: 8px; }
    .form-control { width: 100%; background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 18px; padding: 8px 12px; outline: none; }
    .form-control:focus { border-color: #00ff88; box-shadow: 0 0 8px rgba(0,255,136,0.3); }
    .form-select { width: 100%; background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 18px; padding: 8px 12px; outline: none; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
</style>

<div style="max-width:600px;">
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">📋 BUAT ORDER BARU</div>
        </div>
        <div class="panel-body">
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">PILIH PELANGGAN</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->nama }} - {{ $customer->no_hp }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">PILIH LAYANAN</label>
                    <select name="service_id" class="form-select" required>
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->nama_layanan }} - Rp{{ number_format($service->harga_per_kg) }}/kg</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">BERAT (KG)</label>
                        <input type="number" name="berat_kg" step="0.1" class="form-control" placeholder="0.0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">TANGGAL MASUK</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">CATATAN</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-success">✓ BUAT ORDER</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-danger">✕ BATAL</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection