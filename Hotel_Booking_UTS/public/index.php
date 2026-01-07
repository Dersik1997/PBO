<?php
require_once __DIR__ . '/../config/config.php';

// Model
$roomModel    = new Room();
$guestModel   = new Guest();
$bookingModel = new Booking();

// Data real dari database
$totalRooms    = $roomModel->countAll() ?? 0;
$totalGuests   = $guestModel->countAll() ?? 0;
$totalBookings = $bookingModel->countAll() ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Hotel - Premium Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #6366f1;
            --dark: #0f172a;
            --light-bg: #f8fafc;
            --sidebar-width: 280px;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light-bg);
            color: var(--dark);
            line-height: 1.6;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e2e8f0;
            padding: 40px 24px;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .sidebar-brand i {
            font-size: 24px;
            color: var(--primary);
        }

        .sidebar-brand h2 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .menu-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 15px;
            padding-left: 10px;
            font-weight: 700;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #64748b;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu a i {
            font-size: 18px;
            width: 24px;
        }

        .menu a:hover, .menu a.active {
            background: #f1f5f9;
            color: var(--primary);
        }

        .menu a.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
        }

        /* ===== HEADER ===== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        .date-badge {
            background: white;
            padding: 10px 20px;
            border-radius: 100px;
            box-shadow: var(--card-shadow);
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        /* ===== STATS GRID ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 48px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .icon-blue { background: #eff6ff; color: #3b82f6; }
        .icon-purple { background: #f5f3ff; color: #8b5cf6; }
        .icon-orange { background: #fff7ed; color: #f97316; }

        .stat-info h3 {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 4px;
        }

        .stat-info .number {
            font-size: 28px;
            font-weight: 700;
        }

        /* ===== MODULES GRID ===== */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .module-card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            box-shadow: var(--card-shadow);
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }

        .module-card:hover {
            border-color: var(--primary);
        }

        .module-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .module-card p {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 24px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-blue { background: #3b82f6; color: white; }
        .btn-purple { background: #8b5cf6; color: white; }
        .btn-green { background: #10b981; color: white; }
        .btn-dark { background: var(--dark); color: white; }

        .btn-action:hover {
            opacity: 0.9;
            gap: 12px;
        }

        footer {
            margin-top: 60px;
            padding-bottom: 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        /* Responsif */
        @media (max-width: 1024px) {
            .stats-grid, .modules-grid { grid-template-columns: 1fr; }
            .sidebar { width: 80px; padding: 40px 10px; }
            .sidebar-brand h2, .menu-label, .menu span { display: none; }
            .main-content { margin-left: 80px; }
            .menu a { justify-content: center; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-hotel"></i>
            <h2>GRAND HOTEL</h2>
        </div>

        <p class="menu-label">Main Menu</p>
        <nav class="menu">
            <a href="index.php" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a>
            <a href="rooms.php"><i class="fas fa-bed"></i> <span>Master Kamar</span></a>
            <a href="guests.php"><i class="fas fa-users"></i> <span>Master Tamu</span></a>
            <a href="booking_create.php"><i class="fas fa-calendar-check"></i> <span>Booking Baru</span></a>
            <a href="booking_report.php"><i class="fas fa-file-invoice-dollar"></i> <span>Laporan</span></a>
        </nav>
    </aside>

    <main class="main-content">

        <header class="header">
            <div>
                <h1>Dashboard Overview</h1>
                <p style="color: #64748b;">Selamat datang kembali di panel administrasi.</p>
            </div>
            <div class="date-badge">
                <i class="far fa-calendar-alt" style="margin-right: 8px;"></i>
                <?= date('l, d F Y'); ?>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Kamar</h3>
                    <div class="number"><?= $totalRooms; ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Tamu</h3>
                    <div class="number"><?= $totalGuests; ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fas fa-book-bookmark"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Booking</h3>
                    <div class="number"><?= $totalBookings; ?></div>
                </div>
            </div>
        </section>

        <section class="modules-grid">
            <div class="module-card">
                <h3><i class="fas fa-bed" style="color: #3b82f6;"></i> Master Kamar</h3>
                <p>Atur ketersediaan kamar, manajemen tipe (Deluxe/Suite), dan penyesuaian harga real-time.</p>
                <a href="rooms.php" class="btn-action btn-blue">Kelola Kamar <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="module-card">
                <h3><i class="fas fa-users" style="color: #8b5cf6;"></i> Master Tamu</h3>
                <p>Database pelanggan terpusat. Lihat riwayat kunjungan dan informasi kontak tamu dengan mudah.</p>
                <a href="guests.php" class="btn-action btn-purple">Kelola Tamu <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="module-card">
                <h3><i class="fas fa-calendar-plus" style="color: #10b981;"></i> Reservasi Baru</h3>
                <p>Input data pemesanan baru, pilih kamar tersedia, dan kalkulasi biaya secara otomatis.</p>
                <a href="booking_create.php" class="btn-action btn-green">Buat Booking <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="module-card">
                <h3><i class="fas fa-chart-line" style="color: #0f172a;"></i> Laporan Keuangan</h3>
                <p>Pantau performa hotel melalui laporan pendapatan dan statistik okupansi bulanan.</p>
                <a href="booking_report.php" class="btn-action btn-dark">Lihat Laporan <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>

        <footer>
            <p>&copy; 2023 Praktikum PBO – Hotel System Edition. Built with PHP Native OOP.</p>
        </footer>

    </main>
</div>

</body>
</html>