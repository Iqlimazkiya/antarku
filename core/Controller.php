<?php
abstract class Controller
{
    protected function render(string $view, array $d = []): void
    {
        $GLOBALS['old'] = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        extract($d, EXTR_SKIP);
        ob_start();
        require APP_PATH . "/views/$view.php";
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/' . ($layout ?? 'main') . '.php';
    }
    protected function json($data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
    // Pastikan pengguna login dengan peran yang benar
    protected function guard(string $role): void
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== $role) {
            redirect('/');
        }
    }
    protected function back(string $path, string $pesan, string $tipe = 'error'): void
    {
        flash($tipe, $pesan);
        redirect($path);
    }
    protected function withOld(string $path, string $pesan): void
    {
        $old = $_POST;
        unset($old['password'], $old['_csrf']);
        $_SESSION['old'] = $old;
        $this->back($path, $pesan);
    }
}
