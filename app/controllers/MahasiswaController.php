<?php

use Dompdf\Dompdf;

class MahasiswaController extends Controller {

    public function __construct() {
        // Cek Login: Jika tidak ada session, arahkan ke halaman login
        if (!isset($_SESSION['user_login'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }
    }

    /**
     * Helper untuk membatasi akses khusus Admin
     */
    private function hanyaAdmin() {
        if ($_SESSION['user_login']['role'] !== 'admin') {
            self::setFlash('Akses ditolak! Anda tidak memiliki izin untuk fitur ini.', 'danger');
            header('Location: ' . BASEURL . '/mahasiswa');
            exit;
        }
    }
    
    // Method untuk menampilkan semua data (Dapat diakses Admin & User)
    public function index() {
        $data['judul'] = 'Daftar Mahasiswa';
        $mhsModel = $this->model('Mahasiswa');

        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';

        if (!empty($search) || !empty($jurusan)) {
            $data['mhs'] = $mhsModel->searchAndFilter($search, $jurusan);
        } else {
            $data['mhs'] = $mhsModel->getAll();
        }

        $data['keyword'] = $search;
        $data['jurusan_pilihan'] = $jurusan;

        $this->view('mahasiswa/index', $data);
    }

    // --- FITUR EXPORT (Dapat diakses Admin & User) ---

    public function exportCSV() {
        $search = $_GET['search'] ?? '';
        $jurusan = $_GET['jurusan'] ?? '';
        $mahasiswa = $this->model('Mahasiswa')->searchAndFilter($search, $jurusan);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Data_Mahasiswa_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'NPM', 'Nama Lengkap', 'Fakultas', 'Jurusan', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Status']);

        foreach ($mahasiswa as $mhs) {
            $status = ($mhs['status_id'] == 1) ? 'Aktif' : 'Nonaktif';
            fputcsv($output, [
                $mhs['id'], $mhs['npm'], $mhs['nama'], $mhs['fakultas'], 
                $mhs['jurusan'], $mhs['tempat_lahir'], $mhs['tanggal_lahir'], 
                $mhs['jenis_kelamin'], $status
            ]);
        }
        fclose($output);
        exit;
    }

    public function exportPDF() {
        $search = $_GET['search'] ?? '';
        $jurusan = $_GET['jurusan'] ?? '';
        $data['mhs'] = $this->model('Mahasiswa')->searchAndFilter($search, $jurusan);

        $dompdf = new Dompdf();
        ob_start();
        ?>
        <style>
            table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
            th, td { border: 1px solid #333; padding: 8px; text-align: left; font-size: 12px; }
            th { background-color: #f2f2f2; }
            h2 { text-align: center; font-family: sans-serif; }
        </style>
        <h2>Laporan Data Mahasiswa</h2>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>NPM</th><th>Nama</th><th>Fakultas</th><th>Jurusan</th><th>Gender</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($data['mhs'] as $mhs) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $mhs['npm']; ?></td>
                    <td><?= $mhs['nama']; ?></td>
                    <td><?= $mhs['fakultas']; ?></td>
                    <td><?= $mhs['jurusan']; ?></td>
                    <td><?= $mhs['jenis_kelamin']; ?></td>
                    <td><?= ($mhs['status_id'] == 1) ? 'Aktif' : 'Nonaktif'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        $html = ob_get_clean();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("Data_Mahasiswa_" . date('Y-m-d') . ".pdf", ["Attachment" => 1]);
        exit;
    }

    // --- METHOD MODIFIKASI DATA (Hanya Admin) ---

    public function create() {
        $this->hanyaAdmin(); // Validasi Role
        $data['judul'] = 'Tambah Mahasiswa';
        $this->view('mahasiswa/create', $data);
    }

    public function store() {
        $this->hanyaAdmin(); // Validasi Role
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Mahasiswa')->create($_POST)) {
                self::setFlash('Data berhasil ditambahkan', 'success');
                header('Location: ' . BASEURL . '/mahasiswa');
                exit;
            }
        }
    }

    public function edit($id) {
        $this->hanyaAdmin(); // Validasi Role
        $data['judul'] = 'Edit Mahasiswa';
        $data['mhs'] = $this->model('Mahasiswa')->find($id);
        
        if (!$data['mhs']) {
            self::setFlash('Data tidak ditemukan', 'danger');
            header('Location: ' . BASEURL . '/mahasiswa');
            exit;
        }
        
        $this->view('mahasiswa/edit', $data);
    }

    public function update($id) {
        $this->hanyaAdmin(); // Validasi Role
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->model('Mahasiswa')->update($id, $_POST)) {
                self::setFlash('Data berhasil diperbarui', 'success');
                header('Location: ' . BASEURL . '/mahasiswa');
                exit;
            }
        }
    }

    public function delete($id) {
        $this->hanyaAdmin(); // Validasi Role
        if ($this->model('Mahasiswa')->delete($id)) {
            self::setFlash('Data berhasil dihapus', 'success');
            header('Location: ' . BASEURL . '/mahasiswa');
            exit;
        }
    }
}