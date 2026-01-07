<?php

// CLASS: Cetakan untuk mengatur koneksi ke database.
class Database
{
    // ENKAPSULASI: Semua atribut di bawah bersifat 'private'.
    // Konfigurasi database seperti password disembunyikan dari luar class.
    private static $instance = null;
    private $connection;

    private $host = 'localhost';
    private $dbname = 'hotel_boking'; // SESUAIKAN DENGAN DATABASE KAMU
    private $username = 'root';
    private $password = '';

    // ENKAPSULASI: Constructor dibuat 'private' (Singleton Pattern)
    // agar tidak ada yang bisa membuat objek Database dengan kata kunci 'new' dari luar.
    private function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // METHOD: Fungsi statis untuk mengambil satu-satunya instansi/objek database.
    public static function getInstance()
    {
        if (self::$instance === null) {
            // OBJEK: Instansiasi objek Database dilakukan di dalam sini.
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // METHOD: Getter untuk memberikan akses ke koneksi PDO.
    public function getConnection()
    {
        return $this->connection;
    }
}