<?php
/* Dipanggil dari public/index.php lewat (new App())->run()*/
class App
{
   
    private array $routes = [
        // Auth
        ['GET',  '/',                  'AuthController', 'peran'],
        ['GET',  '/login/penumpang',   'AuthController', 'loginPenumpang'],
        ['POST', '/login/penumpang',   'AuthController', 'prosesLoginPenumpang'],
        ['GET',  '/login/driver',      'AuthController', 'loginDriver'],
        ['POST', '/login/driver',      'AuthController', 'prosesLoginDriver'],
        ['GET',  '/daftar',            'AuthController', 'daftar'],
        ['POST', '/daftar',            'AuthController', 'prosesDaftar'],
        ['GET',  '/keluar',            'AuthController', 'keluar'],
        ['POST', '/keluar',            'AuthController', 'keluar'],
        ['GET',  '/logout',            'AuthController', 'keluar'],
        ['POST', '/logout',            'AuthController', 'keluar'],

        // Penumpang
        ['GET',  '/penumpang',                          'PenumpangController', 'beranda'],
        ['GET',  '/penumpang/pesan',                    'PenumpangController', 'pesan'],
        ['POST', '/penumpang/pesan',                    'PenumpangController', 'simpanPesanan'],
        ['GET',  '/penumpang/pesanan/{id}',             'PenumpangController', 'pesanan'],
        ['POST', '/penumpang/pesanan/{id}/batal',       'PenumpangController', 'batal'],
        ['POST', '/penumpang/pesanan/{id}/ulasan',      'PenumpangController', 'ulasan'],
        ['POST', '/penumpang/penawaran/{id}/terima',    'PenumpangController', 'terimaPenawaran'],
        ['POST', '/penumpang/penawaran/{id}/tolak',     'PenumpangController', 'tolakPenawaran'],
        ['GET',  '/penumpang/penawaran/{id}/baru',      'PenumpangController', 'formTawarBalik'],
        ['POST', '/penumpang/penawaran/{id}/baru',      'PenumpangController', 'kirimTawarBalik'],
        ['GET',  '/penumpang/riwayat',                  'PenumpangController', 'riwayat'],
        ['GET',  '/penumpang/bantuan',                  'PenumpangController', 'bantuan'],

        // Driver
        ['GET',  '/driver',                             'DriverController', 'beranda'],
        ['POST', '/driver/status',                      'DriverController', 'status'],
        ['POST', '/driver/posisi',                      'DriverController', 'posisi'],
        ['GET',  '/driver/pesanan',                     'DriverController', 'daftarPesanan'],
        ['GET',  '/driver/pesanan/{id}',                'DriverController', 'pesanan'],
        ['POST', '/driver/pesanan/{id}/terima',         'DriverController', 'terima'],
        ['POST', '/driver/pesanan/{id}/abaikan',        'DriverController', 'abaikan'],
        ['GET',  '/driver/pesanan/{id}/tawar',          'DriverController', 'formTawar'],
        ['POST', '/driver/pesanan/{id}/tawar',          'DriverController', 'kirimTawar'],
        ['POST', '/driver/pesanan/{id}/tiba',           'DriverController', 'tiba'],
        ['POST', '/driver/pesanan/{id}/selesai',        'DriverController', 'selesai'],
        ['POST', '/driver/pesanan/{id}/ulasan',         'DriverController', 'ulasan'],
        ['POST', '/driver/penawaran/{id}/sepakat',      'DriverController', 'sepakat'],
        ['GET',  '/driver/riwayat',                     'DriverController', 'riwayat'],
        ['GET',  '/driver/saldo',                       'DriverController', 'saldo'],
        ['POST', '/driver/saldo/tarik',                 'DriverController', 'tarik'],

        // API (polling)
        ['GET',  '/api/pesanan/{id}/sig',               'ApiController', 'pesananSig'],
        ['GET',  '/api/driver/sig',                     'ApiController', 'driverSig'],
        ['GET',  '/api/riwayat/sig',                    'ApiController', 'riwayatSig'],
    ];

    public function run(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path   = $this->path();

        if (strpos($path, '/assets/') === 0) {
            $this->sajikanAset(substr($path, strlen('/assets/')));
            return;
        }

        $pathCocok = false;
        foreach ($this->routes as [$m, $pola, $ctrl, $aksi]) {
            $regex = '#^' . str_replace('{id}', '(\d+)', $pola) . '$#';
            if (!preg_match($regex, $path, $hit)) {
                continue;
            }
            $pathCocok = true;
            if ($m !== $method) {
                continue;
            }
            if ($method === 'POST' && !$this->csrfValid()) {
                http_response_code(419);
                echo 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.';
                return;
            }
            $args = array_map('intval', array_slice($hit, 1));
            (new $ctrl())->$aksi(...$args);
            return;
        }

        if ($pathCocok) {
            http_response_code(405);
            echo '405 - Metode tidak diizinkan.';
            return;
        }
        $this->tidakDitemukan($path);
    }

    private function sajikanAset(string $rel): void
    {
        $dir  = realpath(ROOT . '/public/aset');
        $file = $dir ? realpath($dir . '/' . $rel) : false;
        $ext  = strtolower(pathinfo((string) $file, PATHINFO_EXTENSION));

        if (!$file || strpos($file, $dir) !== 0 || !is_file($file) || in_array($ext, ['php', 'phtml', 'htaccess'], true)) {
            http_response_code(404);
            echo '404 - Berkas tidak ditemukan.';
            return;
        }
        $mime = [
            'css' => 'text/css', 'js' => 'application/javascript', 'json' => 'application/json',
            'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif',
            'svg' => 'image/svg+xml', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
            'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'map' => 'application/json',
        ][$ext] ?? 'application/octet-stream';

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: public, max-age=3600');
        readfile($file);
    }

    /** Path URL tanpa folder dasar (mendukung /antarku/public, /antarku, atau root). */
    private function path(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);

        $bases = [
            rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/'),
            defined('BASE_URL') ? BASE_URL : '',
        ];
        usort($bases, fn($a, $b) => strlen($b) <=> strlen($a));
        foreach ($bases as $b) {
            if ($b !== '' && strpos($path, $b) === 0) {
                $path = substr($path, strlen($b));
                break;
            }
        }
        if (strpos($path, '/index.php') === 0) {
            $path = substr($path, strlen('/index.php'));
        }
        $path = '/' . trim($path, '/');
        return $path;
    }

    private function csrfValid(): bool
    {
        if (!cfg('app.csrf', true)) {
            return true;
        }
        $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return $token !== '' && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    }

    private function tidakDitemukan(string $path): void
    {
        http_response_code(404);
        if (class_exists('ErrorController')) {
            foreach (['tidakDitemukan', 'notFound', 'e404', 'index'] as $m) {
                if (method_exists('ErrorController', $m)) {
                    (new ErrorController())->$m();
                    return;
                }
            }
        }
        echo '404 - Halaman tidak ditemukan: ' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
    }
}