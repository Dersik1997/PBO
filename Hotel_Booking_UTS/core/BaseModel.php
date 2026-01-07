<?php

// IMPLEMENTASI KELAS ABSTRAK: Class ini adalah kerangka dasar (BaseModel)
// Tidak bisa dibuat objeknya langsung, hanya untuk diturunkan (warisan).
abstract class BaseModel
{
    // ENKAPSULASI: Menggunakan 'protected' agar variabel $db dan $table 
    // hanya bisa diakses oleh dirinya sendiri dan kelas-kelas warisannya.
    protected $db;
    protected $table;

    // METHOD: Fungsi constructor yang otomatis memberikan koneksi DB ke setiap anak class-nya.
    public function __construct()
    {
        // Semua class turunan otomatis punya koneksi database
        $this->db = Database::getInstance()->getConnection();
    }

    // POLIMORFISME & ABSTRAK: Method getAll() didefinisikan sebagai abstract.
    // Ini mewajibkan setiap kelas anak untuk membuat isi fungsi getAll() masing-masing.
    abstract public function getAll();

    // METHOD: Fungsi umum yang diwariskan untuk menghitung jumlah data.
    public function countAll()
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}