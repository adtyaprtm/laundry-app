<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixelWash - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323:wght@400&display=swap" rel="stylesheet">
    @yield('styles')
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323:wght@400&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; }

    /* SCANLINE EFFECT */
    body::after { content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,0,0,0.08) 2px, rgba(0,0,0,0.08) 4px); pointer-events: none; z-index: 9999; }

    /* GRID BACKGROUND */
    body::before { content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-image: linear-gradient(rgba(0,212,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(0,212,255,0.03) 1px, transparent 1px); background-size: 20px 20px; pointer-events: none; z-index: 0; }

    body { background: #1a1a2e; font-family: 'Press Start 2P', monospace; color: #e8f4fd; min-height: 100vh; }

    .app-container { display: flex; min-height: 100vh; position: relative; z-index: 1; }

    /* SIDEBAR */
    .sidebar { width: 220px; background: #16213e; border-right: 3px solid #00d4ff; display: flex; flex-direction: column; flex-shrink: 0; box-shadow: 4px 0 20px rgba(0,212,255,0.15); }
    .sidebar-logo { padding: 20px 16px; border-bottom: 3px solid #00d4ff; text-align: center; background: rgba(0,212,255,0.05); }
    .logo-icon { font-size: 28px; display: block; margin-bottom: 8px; animation: float 3s ease-in-out infinite; }
    .logo-text { font-size: 10px; color: #00d4ff; letter-spacing: 2px; text-shadow: 0 0 10px rgba(0,212,255,0.8); }
    .logo-sub { font-family: 'VT323', monospace; font-size: 14px; color: #8892a4; margin-top: 4px; }
    .nav-section { padding: 12px 0; border-bottom: 2px solid rgba(0,212,255,0.2); }
    .nav-label { font-size: 6px; color: #8892a4; padding: 6px 16px 4px; letter-spacing: 2px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 16px; font-size: 7px; color: #8892a4; border-left: 3px solid transparent; text-decoration: none; transition: all 0.1s; }
    .nav-item:hover { background: rgba(0,212,255,0.1); color: #00d4ff; border-left: 3px solid #00d4ff; text-shadow: 0 0 8px rgba(0,212,255,0.6); }
    .nav-item.active { background: rgba(0,212,255,0.1); color: #00d4ff; border-left: 3px solid #00d4ff; text-shadow: 0 0 8px rgba(0,212,255,0.6); }
    .nav-icon { font-size: 14px; width: 16px; text-align: center; }

    /* MAIN */
    .main-content { flex: 1; display: flex; flex-direction: column; }
    .topbar { background: #16213e; border-bottom: 3px solid #00d4ff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,212,255,0.1); }
    .page-title { font-size: 10px; color: #00d4ff; text-shadow: 0 0 10px rgba(0,212,255,0.8); }
    .page-title::before { content: '> '; color: #00ff88; animation: blink 1s step-end infinite; }
    .page-content { flex: 1; padding: 24px; overflow-y: auto; }

    /* BUTTONS */
    .btn { font-family: 'Press Start 2P', monospace; font-size: 7px; padding: 8px 14px; cursor: pointer; border: none; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: transform 0.05s; image-rendering: pixelated; }
    .btn:hover { filter: brightness(1.2); }
    .btn:active { transform: translate(2px, 2px); filter: brightness(0.9); }
    .btn-primary { background: #00d4ff; color: #1a1a2e; border: 3px solid #00a0c4; box-shadow: 4px 4px 0 rgba(0,212,255,0.3), 0 0 15px rgba(0,212,255,0.2); }
    .btn-primary:hover { box-shadow: 6px 6px 0 rgba(0,212,255,0.4), 0 0 20px rgba(0,212,255,0.4); }
    .btn-success { background: #00ff88; color: #1a1a2e; border: 3px solid #00cc6a; box-shadow: 4px 4px 0 rgba(0,255,136,0.3), 0 0 15px rgba(0,255,136,0.2); }
    .btn-success:hover { box-shadow: 6px 6px 0 rgba(0,255,136,0.4), 0 0 20px rgba(0,255,136,0.4); }
    .btn-danger { background: #ff2d55; color: white; border: 3px solid #cc2244; box-shadow: 4px 4px 0 #8b0000, 0 0 15px rgba(255,45,85,0.2); }
    .btn-danger:hover { box-shadow: 6px 6px 0 #8b0000, 0 0 20px rgba(255,45,85,0.4); }
    .btn-yellow { background: #ffd700; color: #1a1a2e; border: 3px solid #ccaa00; box-shadow: 4px 4px 0 rgba(255,215,0,0.3), 0 0 15px rgba(255,215,0,0.2); }
    .btn-yellow:hover { box-shadow: 6px 6px 0 rgba(255,215,0,0.4), 0 0 20px rgba(255,215,0,0.4); }

    /* PANEL */
    .panel { background: #16213e; border: 3px solid #00d4ff; box-shadow: 4px 4px 0 rgba(0,212,255,0.2), 0 0 20px rgba(0,212,255,0.1); margin-bottom: 20px; }
    .panel-header { padding: 12px 16px; border-bottom: 3px solid #00d4ff; display: flex; align-items: center; justify-content: space-between; background: rgba(0,212,255,0.05); }
    .panel-title { font-size: 8px; color: #00d4ff; text-shadow: 0 0 8px rgba(0,212,255,0.6); }
    .panel-body { padding: 16px; }

    /* ALERT */
    .alert-success { background: rgba(0,255,136,0.1); border: 2px solid #00ff88; color: #00ff88; padding: 10px 16px; margin-bottom: 16px; font-size: 8px; box-shadow: 0 0 15px rgba(0,255,136,0.2); animation: fadeIn 0.3s ease; }

    /* TABLE */
    .data-table { width: 100%; border-collapse: collapse; font-size: 7px; }
    .data-table th { text-align: left; padding: 8px 10px; background: rgba(0,212,255,0.08); color: #00d4ff; border-bottom: 2px solid #00d4ff; font-size: 6px; letter-spacing: 1px; }
    .data-table td { padding: 10px; border-bottom: 1px solid rgba(0,212,255,0.1); font-family: 'VT323', monospace; font-size: 16px; transition: background 0.1s; }
    .data-table tr:hover td { background: rgba(0,212,255,0.07); box-shadow: inset 3px 0 0 #00d4ff; }

    /* FORM */
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 7px; color: #00d4ff; margin-bottom: 8px; text-shadow: 0 0 6px rgba(0,212,255,0.5); }
    .form-control { width: 100%; background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 18px; padding: 8px 12px; outline: none; transition: border-color 0.1s, box-shadow 0.1s; }
    .form-control:focus { border-color: #00ff88; box-shadow: 0 0 12px rgba(0,255,136,0.4), inset 0 0 8px rgba(0,255,136,0.05); }
    .form-select { width: 100%; background: #0d0d0d; border: 2px solid #00d4ff; color: #e8f4fd; font-family: 'VT323', monospace; font-size: 18px; padding: 8px 12px; outline: none; }
    .form-select:focus { border-color: #00ff88; box-shadow: 0 0 12px rgba(0,255,136,0.4); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* SCROLLBAR */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #0d0d0d; }
    ::-webkit-scrollbar-thumb { background: #00d4ff; }

    /* ANIMATIONS */
    @keyframes blink { 50% { opacity: 0; } }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes glow { 0%, 100% { box-shadow: 0 0 5px rgba(0,212,255,0.3); } 50% { box-shadow: 0 0 20px rgba(0,212,255,0.8); } }
</style>
    @yield('styles')
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="logo-icon">🧺</span>
            <div class="logo-text">PIXELWASH</div>
            <div class="logo-sub">LAUNDRY SYSTEM</div>
        </div>
        <div class="nav-section">
            <div class="nav-label">MAIN MENU</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⊞</span> DASHBOARD
            </a>
            <a href="{{ route('orders.create') }}" class="nav-item {{ request()->is('orders/create') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> ORDER BARU
            </a>
            <a href="{{ route('orders.index') }}" class="nav-item {{ request()->is('orders') ? 'active' : '' }}">
                <span class="nav-icon">🔍</span> TRACKING
            </a>
        </div>
        <div class="nav-section">
            <div class="nav-label">DATA</div>
            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->is('customers*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> PELANGGAN
            </a>
            <a href="{{ route('services.index') }}" class="nav-item {{ request()->is('services*') ? 'active' : '' }}">
                <span class="nav-icon">👗</span> LAYANAN
            </a>
        </div>
    </aside>
    <div class="main-content">
        <div class="topbar">
            <div class="page-title">@yield('title')</div>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">+ ORDER BARU</a>
        </div>
        <div class="page-content">
            @if(session('success'))
                <div class="alert-success">✓ {{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>