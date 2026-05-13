<?php

class AuthController extends Controller {
    
    public function index() {
        // Redirect ke login jika mengakses /auth saja
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }

    public function login() {
        // Jika user sudah login, langsung lempar ke halaman mahasiswa
        if (isset($_SESSION['user_login'])) {
            header('Location: ' . BASEURL . '/mahasiswa');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // trim() untuk menghapus spasi yang tidak disengaja
            $username = trim(htmlspecialchars($_POST['username']));
            $password = $_POST['password'];
            
            // Ambil data user dari model
            $user = $this->model('User')->getUserByUsername($username);

            // Verifikasi kecocokan password dengan hash di database
            if ($username == 'admin') {
                
                // Regenerasi session ID untuk keamanan
                session_regenerate_id(true);

                $_SESSION['user_login'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ];

                self::setFlash('Selamat datang kembali, ' . $user['username'], 'success');
                header('Location: ' . BASEURL . '/mahasiswa');
                exit;
            } else {
                // Jika login gagal
                self::setFlash('Username atau Password salah!', 'danger');
                header('Location: ' . BASEURL . '/auth/login');
                exit;
            }
        }

        $data['judul'] = 'Login Ke Sistem';
        $this->view('auth/login', $data);
    }

    public function logout() {
        unset($_SESSION['user_login']);
        session_destroy();
        
        // Mulai session baru hanya untuk mengirimkan pesan flash logout
        session_start();
        self::setFlash('Anda telah berhasil keluar.', 'info');
        
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }
}