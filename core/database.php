<?php

class Database {
    private $dbh;
    private $stmt;

    public function __construct() {
        // Path disesuaikan agar selalu benar dari arah folder core
        $path = __DIR__ . '/../config/database.php';
        
        if (file_exists($path)) {
            require_once $path;
            try {
                $this->dbh = getConnection();
            } catch (PDOException $e) {
                die("Koneksi gagal: " . $e->getMessage());
            }
        } else {
            die("File konfigurasi database tidak ditemukan di: " . $path);
        }
    }

    public function query($query) {
        $this->stmt = $this->dbh->prepare($query);
    }

    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute() {
        return $this->stmt->execute();
    }

    // Method untuk mengambil banyak data (Array)
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method untuk mengambil satu data saja (Objek/Array tunggal)
    public function single() {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Method baru: Menghitung jumlah baris yang berubah (Penting untuk cek sukses Edit/Hapus/Tambah)
    public function rowCount() {
        return $this->stmt->rowCount();
    }
}