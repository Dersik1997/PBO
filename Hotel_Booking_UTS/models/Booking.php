<?php

require_once 'Room.php';

// PEWARISAN (INHERITANCE): Class Booking mendapatkan warisan dari BaseModel.
// 'Booking' adalah anak, 'BaseModel' adalah induk/ayahnya.
class Booking extends BaseModel
{
    protected $table = 'bookings';

    // ENKAPSULASI & ATRIBUT: Variabel internal untuk data booking yang bersifat private.
    private $guestId;
    private $roomId;
    private $checkIn;
    private $checkOut;

    // METHOD: Constructor untuk mengisi data saat objek booking dibuat.
    public function __construct(
        $guestId = null,
        $roomId = null,
        $checkIn = null,
        $checkOut = null
    ) {
        // Memanggil constructor milik induknya (BaseModel) agar koneksi DB aktif.
        parent::__construct();
        $this->guestId  = $guestId;
        $this->roomId   = $roomId;
        $this->checkIn  = $checkIn;
        $this->checkOut = $checkOut;
    }

    // POLIMORFISME: Mengisi (override) method getAll() yang diwajibkan oleh induknya.
    // Isinya khusus untuk mengambil data dari tabel bookings.
    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table}";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // METHOD: Fungsi untuk membuat laporan detail booking dengan JOIN.
    public function getReport()
    {
        $sql = "
            SELECT 
                bookings.id,
                guests.name AS guest_name,
                guests.phone AS guest_phone,
                rooms.room_number,
                bookings.check_in,
                bookings.check_out,
                bookings.total_price
            FROM bookings
            JOIN guests ON bookings.guest_id = guests.id
            JOIN rooms ON bookings.room_id = rooms.id
            ORDER BY bookings.check_in DESC
        ";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // METHOD: Fungsi untuk menyimpan data booking ke database.
    public function save()
    {
        $totalPrice = $this->hitungTotalHarga();

        $sql = "INSERT INTO {$this->table}
                (guest_id, room_id, check_in, check_out, total_price)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $this->guestId,
            $this->roomId,
            $this->checkIn,
            $this->checkOut,
            $totalPrice
        ]);

        // OBJEK: Di sini kita membuat objek baru dari class Room.
        $room = new Room();
        $room->updateStatus($this->roomId, 'occupied');
    }

    // ENKAPSULASI: Method private ini hanya boleh dipanggil di dalam class Booking saja.
    private function hitungTotalHarga()
    {
        $stmt = $this->db->prepare(
            "SELECT price FROM rooms WHERE id=?"
        );
        $stmt->execute([$this->roomId]);
        $price = $stmt->fetchColumn();

        $hari = (new DateTime($this->checkIn))
            ->diff(new DateTime($this->checkOut))->days;

        return $price * max(1, $hari);
    }
}