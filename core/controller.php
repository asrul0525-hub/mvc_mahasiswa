<?php

class Controller {
    public function view($view, $data = []) {
        // 1. Extract data agar bisa dipanggil sebagai variabel di view
        extract($data); 

        // 2. Mulai Output Buffering untuk menangkap konten view
        ob_start();
        require_once '../app/views/' . $view . '.php';
        $content = ob_get_clean(); // Simpan isi file view ke variabel $content

        // 3. Panggil Layout Header (Tempat link Bootstrap berada)
        require_once '../app/views/layouts/header.php';

        // 4. Tampilkan konten utama
        echo $content;

        // 5. Panggil Layout Footer
        require_once '../app/views/layouts/footer.php';
    }

    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    // Helper Tanggal Indonesia
    public function tgl_indo($tanggal) {
        if(!$tanggal) return '-';
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $pecahkan = explode('-', $tanggal);
        return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
    }

    // Sistem Flash Message (Gunakan class Bootstrap agar selaras)
    public static function setFlash($pesan, $tipe) {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'tipe'  => $tipe // Gunakan 'success', 'danger', 'warning', dll
        ];
    }

    public static function flash() {
        if (isset($_SESSION['flash'])) {
            // Menggunakan class Alert dari Bootstrap 5
            echo '<div class="alert alert-' . $_SESSION['flash']['tipe'] . ' alert-dismissible fade show" role="alert">
                    <strong>' . ($_SESSION['flash']['tipe'] == 'success' ? 'Berhasil!' : 'Perhatian!') . '</strong> ' . $_SESSION['flash']['pesan'] . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
            unset($_SESSION['flash']);
        }
    }
}