@extends('layouts.app')

@section('title', 'DASHBOARD')

@section('content')
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: #16213e; border: 3px solid #00d4ff; padding: 16px; box-shadow: 4px 4px 0 rgba(0,212,255,0.3); }
    .stat-card.green { border-color: #00ff88; box-shadow: 4px 4px 0 rgba(0,255,136,0.3); }
    .stat-card.yellow { border-color: #ffd700; box-shadow: 4px 4px 0 rgba(255,215,0,0.3); }
    .stat-card.red { border-color: #ff2d55; box-shadow: 4px 4px 0 rgba(255,45,85,0.3); }
    .stat-icon { font-size: 24px; display: block; margin-bottom: 10px; }
    .stat-label { font-size: 6px; color: #8892a4; margin-bottom: 8px; }
    .stat-value { font-family: 'VT323', monospace; font-size: 36px; }
    .stat-card .stat-value { color: #00d4ff; }
    .stat-card.green .stat-value { color: #00ff88; }
    .stat-card.yellow .stat-value { color: #ffd700; }
    .stat-card.red .stat-value { color: #ff2d55; }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">📦</span>
        <div class="stat-label">ORDER AKTIF</div>
        <div class="stat-value">0</div>
    </div>
    <div class="stat-card green">
        <span class="stat-icon">✅</span>
        <div class="stat-label">SELESAI HARI INI</div>
        <div class="stat-value">0</div>
    </div>
    <div class="stat-card yellow">
        <span class="stat-icon">💰</span>
        <div class="stat-label">PENDAPATAN HARI INI</div>
        <div class="stat-value">0</div>
    </div>
    <div class="stat-card red">
        <span class="stat-icon">⏳</span>
        <div class="stat-label">ANTRIAN</div>
        <div class="stat-value">0</div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title">📋 ORDER TERBARU</div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ ORDER BARU</a>
    </div>
    <div class="panel-body">
        <p style="font-family:'VT323',monospace;font-size:18px;color:#8892a4;text-align:center;padding:20px;">
            Belum ada order. Klik "+ ORDER BARU" untuk mulai!
        </p>
    </div>
</div>
@endsection