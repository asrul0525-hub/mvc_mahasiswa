<?php

class Mahasiswa {
    private $table = 'mahasiswa';
    private $db;

    public function __construct() {
        // GANTI: Jangan gunakan Database::getConnection()
        // GUNAKAN: instansiasi class agar VS Code mengenali method-nya
        $this->db = new Database();
    }

    public function getAll() {
        // GANTI: Pakai wrapper yang sudah kita buat di core/Database.php
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }
}