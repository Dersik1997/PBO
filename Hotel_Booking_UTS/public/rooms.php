<?php
require_once '../config/config.php';

$roomModel = new Room();

// Fitur UPDATE STATUS (Tambahan Baru)
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $newStatus = $_GET['update_status'];
    $roomId = $_GET['id'];
    $roomModel->updateStatus($roomId, $newStatus);
    header("Location: rooms.php");
    exit;
}

// CREATE
if (isset($_POST['create'])) {
    $roomModel->create($_POST['room_number'], $_POST['type'], $_POST['price']);
    header("Location: rooms.php");
    exit;
}

// UPDATE DATA
if (isset($_POST['update'])) {
    $roomModel->update($_POST['id'], $_POST['room_number'], $_POST['type'], $_POST['price']);
    header("Location: rooms.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $roomModel->delete($_GET['delete']);
    header("Location: rooms.php");
    exit;
}

$rooms = $roomModel->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kamar - Grand Hotel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); padding: 40px 20px; }
        .container { max-width: 1000px; margin: 0 auto; }

        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h2 { font-size: 26px; font-weight: 800; color: var(--primary-dark); }

        .card { background: white; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); padding: 25px; border: 1px solid #e2e8f0; }
        .btn-main { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: var(--primary); color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.3s; text-decoration: none; }
        .btn-main:hover { background: var(--primary-dark); transform: translateY(-2px); }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); border-bottom: 2px solid #f1f5f9; }
        td { padding: 18px 15px; font-size: 14px; border-bottom: 1px solid #f1f5f9; }

        .badge { padding: 6px 14px; border-radius: 100px; font-size: 12px; font-weight: 700; }
        .badge-available { background: #dcfce7; color: #166534; }
        .badge-occupied { background: #fee2e2; color: #991b1b; }

        .btn-action { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: none; cursor: pointer; transition: 0.2s; text-decoration: none; }
        .btn-edit { background: #fef9c3; color: #854d0e; margin-right: 5px; }
        .btn-del { background: #fee2e2; color: #991b1b; margin-right: 5px; }
        /* Style baru untuk tombol status */
        .btn-status { background: #e0e7ff; color: #4338ca; }
        .btn-action:hover { filter: brightness(0.9); transform: scale(1.1); }

        .modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); justify-content: center; align-items: center; z-index: 1000; }
        .modal-box { background: white; padding: 35px; width: 100%; max-width: 400px; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: modalIn 0.3s ease-out; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
        .modal-box h3 { margin-bottom: 20px; font-weight: 800; color: var(--primary-dark); }
        .modal-box input { width: 100%; padding: 12px 15px; margin-bottom: 15px; border-radius: 12px; border: 1.5px solid #e2e8f0; font-family: inherit; }
        .modal-footer { display: flex; gap: 10px; margin-top: 10px; }
        .btn-cancel { background: #f1f5f9; color: var(--text-muted); flex: 1; }
    </style>
</head>

<body>

<div class="container">
    <header class="page-header">
        <div>
            <h2><i class="fas fa-bed"></i> Master Kamar</h2>
            <p style="color: var(--text-muted);">Kelola properti dan ketersediaan unit</p>
        </div>
        <button class="btn-main" onclick="openCreate()">
            <i class="fas fa-plus"></i> Tambah Kamar
        </button>
    </header>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No Kamar</th>
                    <th>Tipe</th>
                    <th>Harga / Malam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rooms as $r): ?>
                <tr>
                    <td style="font-weight: 700; color: var(--primary-dark);">#<?= $r['room_number']; ?></td>
                    <td><?= $r['type']; ?></td>
                    <td style="font-weight: 600;">Rp <?= number_format($r['price'],0,',','.'); ?></td>
                    <td>
                        <?php if($r['status']=='available'): ?>
                            <span class="badge badge-available"><i class="fas fa-check-circle"></i> Tersedia</span>
                        <?php else: ?>
                            <span class="badge badge-occupied"><i class="fas fa-times-circle"></i> Terisi</span>
                        <?php endif ?>
                    </td>
                    <td>
                        <?php if($r['status'] == 'available'): ?>
                            <a href="?update_status=occupied&id=<?= $r['id']; ?>" class="btn-action btn-status" title="Set Terisi">
                                <i class="fas fa-sign-in-alt"></i>
                            </a>
                        <?php else: ?>
                            <a href="?update_status=available&id=<?= $r['id']; ?>" class="btn-action btn-status" title="Set Tersedia">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        <?php endif; ?>

                        <button class="btn-action btn-edit" title="Edit Data"
                                onclick="openEdit('<?= $r['id']; ?>', '<?= $r['room_number']; ?>', '<?= $r['type']; ?>', '<?= $r['price']; ?>')">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a class="btn-action btn-del" title="Hapus Kamar"
                           href="?delete=<?= $r['id']; ?>"
                           onclick="return confirm('Hapus kamar ini?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>

        <div style="margin-top: 30px;">
            <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600;">
                <i class="fas fa-chevron-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<div class="modal" id="modal">
    <div class="modal-box">
        <h3 id="modalTitle">Tambah Kamar</h3>
        <form method="POST">
            <input type="hidden" name="id" id="id">
            <label style="font-size: 12px; font-weight: 700; color: var(--text-muted);">NOMOR KAMAR</label>
            <input type="text" name="room_number" id="room_number" placeholder="Contoh: 101" required>
            
            <label style="font-size: 12px; font-weight: 700; color: var(--text-muted);">TIPE KAMAR</label>
            <input type="text" name="type" id="type" placeholder="Contoh: Deluxe" required>
            
            <label style="font-size: 12px; font-weight: 700; color: var(--text-muted);">HARGA PER MALAM</label>
            <input type="number" name="price" id="price" placeholder="Contoh: 500000" required>

            <div class="modal-footer">
                <button class="btn-main" style="flex: 2;" type="submit" name="create" id="btnCreate">Simpan Kamar</button>
                <button class="btn-main" style="flex: 2;" type="submit" name="update" id="btnUpdate">Update Kamar</button>
                <button class="btn-main btn-cancel" type="button" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    // JS tetap sama
    const modal = document.getElementById('modal');
    const modalTitle = document.getElementById('modalTitle');
    const btnCreate = document.getElementById('btnCreate');
    const btnUpdate = document.getElementById('btnUpdate');

    function openCreate(){
        modal.style.display='flex';
        modalTitle.innerText='Tambah Kamar Baru';
        btnCreate.style.display='inline-block';
        btnUpdate.style.display='none';
        document.getElementById('id').value='';
        document.getElementById('room_number').value='';
        document.getElementById('type').value='';
        document.getElementById('price').value='';
    }

    function openEdit(idVal, number, typeVal, priceVal){
        modal.style.display='flex';
        modalTitle.innerText='Edit Kamar';
        btnCreate.style.display='none';
        btnUpdate.style.display='inline-block';
        document.getElementById('id').value = idVal;
        document.getElementById('room_number').value = number;
        document.getElementById('type').value = typeVal;
        document.getElementById('price').value = priceVal;
    }

    function closeModal(){ modal.style.display='none'; }
    window.onclick = function(event) { if (event.target == modal) { closeModal(); } }
</script>

</body>
</html>