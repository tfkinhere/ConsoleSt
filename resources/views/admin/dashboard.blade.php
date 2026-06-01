<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KONSERF</title>
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">KON<span>SERF</span></div>
        <nav class="sidebar-nav">
    <a href="{{ route('admin.dashboard') }}" class="nav-item active">Dashboard</a>
    
    <a href="{{ route('admin.rooms.index') }}" class="nav-item">Manajemen Ruangan</a>
    
    <a href="{{ route('admin.bookings.index') }}" class="nav-item">Daftar Booking</a>
    </nav>
        <div class="sidebar-footer">
            <div class="avatar">SA</div>
            <span class="role-text">Super Admin</span>
        </div>
    </aside>

    <main class="main-content">
        <h1 class="page-title">Dashboard Overview</h1>
        <p class="page-subtitle">Pantau aktivitas dan ketersediaan ruangan hari ini.</p>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Rooms</h3>
                <div class="value">{{ $totalRooms }}</div>
            </div>
            <div class="stat-card">
                <h3>Ruangan Tersedia</h3>
                <div class="value">{{ $ruanganTersedia }}</div>
            </div>
            <div class="stat-card">
                <h3>Ruangan Terpakai</h3>
                <div class="value">{{ $ruanganTerpakai }}</div>
            </div>
        </div>

        <h3 class="section-title">Data Aktivitas Mingguan</h3>
        <div class="chart-section">
            <canvas id="aktivitasChart" height="100"></canvas>
        </div>
    </main>

    <script src="{{ asset('js/admin-dashboard.js') }}"></script>
</body>
</html>