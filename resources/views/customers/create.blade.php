@extends('layouts.app')

@section('title', 'TAMBAH PELANGGAN')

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
            <div class="panel-title">👤 TAMBAH PELANGGAN BARU</div>
        </div>
        <div class="panel-body">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">NAMA PELANGGAN</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap..." required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NO HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx..." required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">ALAMAT</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">STATUS MEMBER</label>
                    <select name="member" class="form-select">
                        <option value="bronze">BRONZE</option>
                        <option value="silver">SILVER</option>
                        <option value="gold">GOLD</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-success">✓ SIMPAN</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-danger">✕ BATAL</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection