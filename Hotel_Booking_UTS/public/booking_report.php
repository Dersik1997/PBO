<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Booking.php';

$bookingModel = new Booking();
$bookings = $bookingModel->getReport();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Booking - Grand Hotel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #0f172a;
            --accent: #3b82f6;
            --bg-body: #f1f5f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            padding: 40px 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* HEADER SECTION */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
        }

        .report-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .report-header p {
            color: var(--text-muted);
            font-size: 15px;
            margin-top: 5px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            color: var(--text-main);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
        }

        .btn-back:hover {
            background: #f8fafc;
            transform: translateX(-5px);
        }

        /* TABLE CARD */
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 18px 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 20px 25px;
            font-size: 14px;
            color: var(--text-main);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fcfdfe;
        }

        /* DATA STYLING */
        .guest-info {
            display: flex;
            flex-direction: column;
        }

        .guest-name {
            font-weight: 700;
            color: var(--primary);
        }

        .guest-phone {
            font-size: 12px;
            color: var(--text-muted);
        }

        .room-badge {
            background: #eff6ff;
            color: #3b82f6;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
        }

        .date-text {
            font-family: monospace;
            font-size: 13px;
            color: #475569;
        }

        .price-tag {
            font-weight: 800;
            color: #10b981;
            font-size: 15px;
        }

        .empty-state {
            padding: 60px 0;
            text-align: center;
        }

        .empty-state i {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-style: italic;
        }

        @media (max-width: 768px) {
            .report-header { flex-direction: column; align-items: flex-start; gap: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    
    <header class="report-header">
        <div>
            <h2>Laporan Reservasi</h2>
            <p>Monitoring data transaksi dan okupansi hotel</p>
        </div>
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </header>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Informasi Tamu</th>
                        <th>No. Kamar</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) > 0): ?>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>
                                <div class="guest-info">
                                    <span class="guest-name"><?= $booking['guest_name']; ?></span>
                                    <span class="guest-phone"><i class="fas fa-phone-alt" style="font-size: 10px;"></i> <?= $booking['guest_phone']; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="room-badge">Room <?= $booking['room_number']; ?></span>
                            </td>
                            <td>
                                <span class="date-text"><?= date('d M Y', strtotime($booking['check_in'])); ?></span>
                            </td>
                            <td>
                                <span class="date-text"><?= date('d M Y', strtotime($booking['check_out'])); ?></span>
                            </td>
                            <td>
                                <span class="price-tag">
                                    Rp <?= number_format($booking['total_price'], 0, ',', '.'); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    <p>Belum ada data reservasi tercatat dalam sistem.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer style="margin-top: 30px; text-align: center; color: var(--text-muted); font-size: 13px;">
        Halaman ini dihasilkan secara otomatis oleh Sistem Manajemen Hotel &copy; <?= date('Y'); ?>
    </footer>
</div>

</body>
</html>