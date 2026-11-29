<?php
class AuthController extends Controller
{
    private function sudahLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect($_SESSION['role'] === 'driver' ? 'driver' : 'penumpang');
        }
    }
    public function peran(): void
    {
        $this->sudahLogin();
        $this->render('auth/peran', ['title' => 'Pilih peran', 'layout' => 'auth']);
    }
    public function loginPenumpang(): void
    {
        $this->sudahLogin();
        $this->render('auth/login_penumpang', ['title' => 'Masuk', 'layout' => 'auth']);
    }
    public function loginDriver(): void
    {
        $this->sudahLogin();
        $this->render('auth/login_driver', ['title' => 'Masuk Driver', 'layout' => 'auth']);
    }
    public function daftar(): void
    {
        $this->sudahLogin();
        $this->render('auth/daftar', ['title' => 'Daftar', 'layout' => 'auth']);
    }

    public function prosesLoginPenumpang(): void
    {
        $identitas = trim($_POST['identitas'] ?? '');
        $u = (new User())->cariPenumpang($identitas);
        if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            $this->withOld('login/penumpang', 'Email/nomor telepon atau password salah.');
        }
        $this->masuk($u, 'penumpang');
    }
    public function prosesLoginDriver(): void
    {
        $kode = strtoupper(trim($_POST['kode_driver'] ?? ''));
        $u = (new User())->cariDriver($kode);
        if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            $this->withOld('login/driver', 'ID Driver atau password salah.');
        }
        if ($u['status_verifikasi'] !== 'terverifikasi') {
            $this->withOld('login/driver', 'Akun driver belum terverifikasi. Hubungi admin.');
        }
        $this->masuk($u, 'driver');
    }

    public function prosesDaftar(): void
    {
        $nama  = trim($_POST['nama'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $telp  = preg_replace('/[\s\-]/', '', trim($_POST['no_telp'] ?? ''));
        $pass  = $_POST['password'] ?? '';
        $user  = new User();

        if (panjang($nama) < 2 || panjang($nama) > 100) {
            $this->withOld('daftar', 'Nama minimal 2 karakter.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->withOld('daftar', 'Format email tidak valid.');
        }
        if (!preg_match('/^\+?\d{9,15}$/', $telp)) {
            $this->withOld('daftar', 'Nomor telepon harus 9–15 digit.');
        }
        if (strlen($pass) < 8) {
            $this->withOld('daftar', 'Password minimal 8 karakter.');
        }
        if ($user->emailAda($email)) {
            $this->withOld('daftar', 'Email sudah terdaftar.');
        }
        if ($user->telpAda($telp)) {
            $this->withOld('daftar', 'Nomor telepon sudah terdaftar.');
        }

        $ids = $user->buatPenumpang($nama, $email, $telp, $pass);
        $this->masuk(['id_user' => $ids['id_user'], 'nama' => $nama, 'id_penumpang' => $ids['id_penumpang']], 'penumpang');
    }

    public function keluar(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect('/');
    }

    private function masuk(array $u, string $role): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id_user'];
        $_SESSION['role']    = $role;
        $_SESSION['nama']    = $u['nama'];
        if ($role === 'penumpang') {
            $_SESSION['penumpang_id'] = (int)$u['id_penumpang'];
        } else {
            $_SESSION['driver_id']    = (int)$u['id_driver'];
        }
        redirect($role);
    }
}
