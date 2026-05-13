<?php
require_once '../config/database.php';

try {
    $db = getConnection();
    if ($db) {
        echo "<h1>Koneksi Berhasil!</h1>";
        echo "Berhasil terhubung ke database: " . DB_NAME;
    }
} catch (Exception $e) {
    echo "<h1>Koneksi Gagal</h1>";
    echo $e->getMessage();
}