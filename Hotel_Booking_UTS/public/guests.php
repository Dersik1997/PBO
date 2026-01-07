<?php
require_once __DIR__ . '/../config/config.php';

$guestModel = new Guest();
$guests = $guestModel->getGuestWithRoom();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Tamu - Grand Hotel System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --emerald: #059669;
            --slate: #64748b;
            --bg: #f8fafc;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: #1e293b; padding: 40px 20px; }
        .container { max-width: 900px; margin: 0 auto; }

        .page-header { margin-bottom: 30px; }
        .page-header h2 { font-size: 28px; font-weight: 800; color: #064e3b; display: flex; align-items: center; gap: 12px; }

        .card { background: white; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--slate); background: #fcfdfe; border-bottom: 1px solid #f1f5f9; }
        td { padding: 20px; font-size: 14px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }

        .guest-box { display: flex; align-items: center; gap: 15px; }
        .avatar { width: 42px; height: 42px; background: #ecfdf5; color: var(--emerald); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 1px solid #d1fae5; }
        
        .guest-name { font-weight: 700; color: #0f172a; display: block; margin-bottom: 2px; }
        .room-info-text { font-size: 12px; font-weight: 600; }
        .text-occupied { color: var(--emerald); }
        .text-finished { color: var(--slate); }

        .badge { padding: 6px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .status-menginap { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-selesai { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .status-baru { background: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; margin-top: 30px; text-decoration: none; color: var(--slate); font-weight: 700; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <header class="page-header">
        <h2><i class="fas fa-users-rectangle"></i> Master Tamu</h2>
    </header>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Data Tamu & Kamar</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($guests)): ?>
                    <?php foreach ($guests as $guest): 
                        $status = $guest['status_tamu'];
                        
                        // Konfigurasi visual berdasarkan status
                        $badgeClass = 'status-baru';
                        $roomClass = 'text-finished';
                        $icon = 'fa-user-plus';
                        
                        if ($status == 'Menginap') {
                            $badgeClass = 'status-menginap';
                            $roomClass = 'text-occupied';
                            $icon = 'fa-door-open';
                        } elseif ($status == 'Selesai') {
                            $badgeClass = 'status-selesai';
                            $roomClass = 'text-finished';
                            $icon = 'fa-clock-rotate-left';
                        }
                    ?>
                    <tr>
                        <td>
                            <div class="guest-box">
                                <div class="avatar"><?= strtoupper(substr($guest['guest_name'], 0, 1)); ?></div>
                                <div>
                                    <span class="guest-name"><?= htmlspecialchars($guest['guest_name']); ?></span>
                                    <span class="room-info-text <?= $roomClass; ?>">
                                        <?php if ($guest['room_number']): ?>
                                            <i class="fas fa-bed"></i> 
                                            <?= $status == 'Menginap' ? 'Sekarang di Kamar ' : 'Pernah di Kamar '; ?> 
                                            <strong><?= $guest['room_number']; ?></strong>
                                        <?php else: ?>
                                            <i class="fas fa-minus"></i> Belum ada riwayat kamar
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: #475569;">
                                <i class="fab fa-whatsapp" style="color: #22c55e;"></i> <?= htmlspecialchars($guest['phone']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= $badgeClass; ?>">
                                <i class="fas <?= $icon; ?>"></i> <?= $status; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align: center; padding: 60px; color: var(--slate);">Belum ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn-back"><i class="fas fa-chevron-left"></i> Kembali ke Dashboard</a>
</div>

</body>
</html>