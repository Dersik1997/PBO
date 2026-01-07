<?php

    // [PEWARISAN / INHERITANCE]: Class Guest mewarisi (extends) dari BaseModel.
    // Artinya, Guest adalah anak dari BaseModel dan mendapatkan semua fungsi dari induknya.
    class Guest extends BaseModel
    {
        // [ATRIBUT]: Variabel yang menyimpan data milik class Guest.
        protected $table = 'guests';

        // [ENKAPSULASI]: Menggunakan modifier 'private'.
        // Data $name dan $phone diproteksi agar tidak bisa diakses langsung dari luar class.
        private $name;
        private $phone;

        // [METHOD CONSTRUCTOR]: Method yang otomatis berjalan saat objek dibuat.
        public function __construct($name = null, $phone = null)
        {
            // Memanggil constructor milik induk (BaseModel) untuk mengaktifkan koneksi database.
            parent::__construct();
            $this->name  = $name;
            $this->phone = $phone;
        }

        // [POLIMORFISME]: Mengimplementasikan ulang method getAll().
        // Meskipun di BaseModel method ini abstrak (kosong), di sini diberikan isi spesifik 
        // untuk mengambil data tamu. Inilah bentuk polimorfisme (banyak bentuk).
        public function getAll()
        {
            $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        // [METHOD TAMBAHAN]: Fungsi khusus untuk mengambil data tamu beserta kamarnya.
        // Dipakai di halaman guests.php
        public function getGuestWithRoom()
        {
            $sql = "SELECT
                        g.id,
                        g.name AS guest_name,
                        g.phone,
                        r.room_number,
                        r.type,
                        b.check_out,
                        CASE 
                            WHEN b.id IS NULL THEN 'Baru'
                            WHEN b.check_out < CURDATE() THEN 'Selesai'
                            ELSE 'Menginap'
                        END AS status_tamu
                    FROM guests g
                    LEFT JOIN (
                        SELECT * FROM bookings 
                        WHERE id IN (SELECT MAX(id) FROM bookings GROUP BY guest_id)
                    ) b ON g.id = b.guest_id
                    LEFT JOIN rooms r ON b.room_id = r.id
                    ORDER BY g.id DESC";

            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        // [METHOD SAVE]: Fungsi untuk menyimpan data tamu baru ke database.
        public function save()
        {
            $sql = "INSERT INTO {$this->table} (name, phone) VALUES (?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$this->name, $this->phone]);

            return $this->db->lastInsertId();
        }
    }