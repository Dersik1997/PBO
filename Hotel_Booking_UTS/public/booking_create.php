<?php
require_once '../config/config.php';
require_once '../models/Room.php';
require_once '../models/Guest.php';
require_once '../models/Booking.php';

$roomModel = new Room();
$rooms = $roomModel->getAvailableRooms();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guest = new Guest($_POST['guest_name'], $_POST['guest_phone']);
    $guestId = $guest->save();

    $booking = new Booking(
        $guestId,
        $_POST['room_id'],
        $_POST['check_in'],
        $_POST['check_out']
    );

    $booking->save();
    header("Location: booking_report.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Booking - Grand Hotel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-light: #f8fafc;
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
            background-color: var(--bg-light);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .booking-container {
            width: 100%;
            max-width: 600px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-header {
            background: var(--primary);
            padding: 40px;
            color: white;
            text-align: center;
            position: relative;
        }

        .form-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            opacity: 0.8;
        }

        .form-body {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width {
            grid-column: span 2;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Khusus Select agar tidak overlap dengan icon */
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
        }

        .form-footer {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-submit {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.3);
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #f1f5f9;
            color: var(--text-muted);
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .form-body { padding: 25px; }
        }
    </style>
</head>
<body>

<div class="booking-container">
    <div class="form-header">
        <h2><i class="fas fa-calendar-check" style="margin-right: 10px;"></i> Buat Reservasi</h2>
        <p>Silakan lengkapi formulir di bawah untuk memesan kamar</p>
    </div>

    <div class="form-body">
        <form method="POST">
            
            <div class="form-grid">
                <div class="form-group full-width">
                    <label>Nama Lengkap Tamu</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="guest_name" class="form-control" placeholder="Contoh: John Doe" required>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label>No. Telepon / WhatsApp</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="guest_phone" class="form-control" placeholder="0812xxxx" required>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label>Pilih Kamar Tersedia</label>
                    <div class="input-wrapper">
                        <i class="fas fa-door-open"></i>
                        <select name="room_id" class="form-control" required>
                            <option value="" disabled selected>Pilih No. Kamar</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?= $room['id']; ?>">
                                    Kamar <?= $room['room_number']; ?> - <?= $room['type']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggal Check-in</label>
                    <div class="input-wrapper">
                        <i class="fas fa-sign-in-alt"></i>
                        <input type="date" name="check_in" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Tanggal Check-out</label>
                    <div class="input-wrapper">
                        <i class="fas fa-sign-out-alt"></i>
                        <input type="date" name="check_out" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="index.php" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">Simpan Reservasi</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>