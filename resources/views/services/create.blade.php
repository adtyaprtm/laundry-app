@extends('layouts.app')

@section('title', 'TAMBAH LAYANAN')

@section('content')
<style>
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 7px; color: #00d4ff; margin-bottom: 8px; }
    .form-control { width: 100%; background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 18px; padding: 8px 12px; outline: none; }
    .form-control:focus { border-color: #00ff88; box-shadow: 0 0 8px rgba(0,255,136,0.3); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
</style>

<div style="max-width:600px;">
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">👗 TAMBAH LAYANAN BARU</div>
        </div>
        <div class="panel-body">
            <form action="{{ route('services.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">NAMA LAYANAN</label>
                    <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci + Setrika..." required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">HARGA PER KG (RP)</label>
                        <input type="number" name="harga_per_kg" class="form-control" placeholder="5000" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ESTIMASI (HARI)</label>
                        <input type="number" name="estimasi_hari" class="form-control" placeholder="2" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">KETERANGAN</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan layanan..."></textarea>
                </div>
                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-success">✓ SIMPAN</button>
                    <a href="{{ route('services.index') }}" class="btn btn-danger">✕ BATAL</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection