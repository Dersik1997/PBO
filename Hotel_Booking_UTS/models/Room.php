<?php

// [PEWARISAN / INHERITANCE]: Class Room mendapatkan warisan dari BaseModel.
// 'Room' adalah anak (child class) dan 'BaseModel' adalah induknya (parent class).
// Karena mewarisi BaseModel, Room bisa menggunakan properti $this->db secara langsung.
class Room extends BaseModel
{
    // [ATRIBUT]: Variabel $table menyimpan nama tabel yang digunakan oleh class ini.
    protected $table = 'rooms';

    // [POLIMORFISME]: Mengimplementasikan (override) method getAll().
    // Method ini wajib ada karena diperintahkan oleh kelas abstrak BaseModel.
    // Isinya khusus untuk mengambil data dari tabel 'rooms'.
    public function getAll()
    {
        return $this->db
            ->query("SELECT * FROM {$this->table} ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // [METHOD]: Fungsi untuk membuat data kamar baru.
    // Menunjukkan peran Class sebagai penyedia logika CRUD.
    public function create($roomNumber, $type, $price)
    {
        $sql = "INSERT INTO {$this->table}
                (room_number, type, price, status)
                VALUES (?, ?, ?, 'available')";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$roomNumber, $type, $price]);
    }

    // [METHOD]: Fungsi untuk memperbarui data kamar yang sudah ada.
    public function update($id, $roomNumber, $type, $price)
    {
        $sql = "UPDATE {$this->table}
                SET room_number=?, type=?, price=?
                WHERE id=?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$roomNumber, $type, $price, $id]);
    }

    // [METHOD]: Fungsi untuk menghapus data kamar berdasarkan ID.
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    // [METHOD]: Fungsi untuk mengambil hanya kamar yang statusnya 'available'.
    public function getAvailableRooms()
    {
        $sql = "SELECT * FROM {$this->table} WHERE status='available'";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // [METHOD]: Fungsi untuk mengubah status kamar (misal: dari available menjadi occupied).
    // Method ini sering dipanggil oleh objek lain (seperti class Booking).
    public function updateStatus($roomId, $status)
    {
        $sql = "UPDATE {$this->table} SET status=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $roomId]);
    }
}