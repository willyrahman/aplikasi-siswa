<?php

class Login extends Controller {
    public function index() {
        $data['judul'] = 'Login';
        $this->view('templates/header_login', $data);
        $this->view('login/index', $data);
        $this->view('templates/footer_login');
    }

    public function process() {
        if(isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = $this->model('User_model')->getUserByUsername($username);

            if($user) {
                // In a real app, use password_verify($password, $user['password'])
                // For this specific request with the SQL provided, we are comparing plain text (or SHA1 if we updated SQL).
                // Based on migrasi_db.php Step 249, we inserted 'admin' and 'petugas' as plain text/SHA1 literals?
                // Actually my SQL in Step 249 inserted explicit SHA1 hashes? 
                // Wait, in Step 249 I removed the comments but kept the VALUES.
                // The VALUES were: ('admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', ...) which is SHA1('admin').
                // So I should verify using SHA1 or just simple check for now.
                // Let's implement robust check: Try password_verify (if bcrypt), then SHA1, then Plain.
                
                if (password_verify($password, $user['password'])) {
                    // Success (Bcrypt)
                    $this->setSession($user);
                } elseif ($user['password'] == sha1($password)) {
                     // Success (SHA1)
                     $this->setSession($user);
                } elseif ($user['password'] == $password) {
                     // Success (Plain)
                     $this->setSession($user);
                } else {
                    Flasher::setFlash('gagal', 'Password salah', 'danger');
                    header('Location: ' . BASEURL . '/login');
                    exit;
                }

            } else {
                Flasher::setFlash('gagal', 'Username tidak ditemukan', 'danger');
                header('Location: ' . BASEURL . '/login');
                exit;
            }
        }
    }

    private function setSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header('Location: ' . BASEURL . '/dashboard');
        exit;
    }

    public function register() {
        $data['judul'] = 'Register';
        $this->view('templates/header_login', $data);
        $this->view('login/register', $data);
        $this->view('templates/footer_login');
    }

    public function processRegister() {
        if(isset($_POST['register'])) {
            // Default role for public registration is 'siswa'
            $data = [
                'nama_lengkap' => $_POST['nama_lengkap'],
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'role' => 'siswa' 
            ];

            if($this->model('User_model')->tambahDataUser($data) > 0) {
                Flasher::setFlash('berhasil', 'dibuat. Silahkan login.', 'success');
                header('Location: ' . BASEURL . '/login');
                exit;
            } else {
                Flasher::setFlash('gagal', 'dibuat', 'danger');
                header('Location: ' . BASEURL . '/login/register');
                exit;
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASEURL . '/login');
        exit;
    }
}
