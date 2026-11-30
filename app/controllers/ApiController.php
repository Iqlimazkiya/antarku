<?php
class ApiController extends Controller
{
    // Tanda perubahan pesanan, dipakai browser untuk memuat ulang halaman bila status berubah
    public function pesananSig(int $id): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->json(['error' => 'unauthorized'], 401);
        }
        $pm = new Pesanan();
        if ($_SESSION['role'] === 'penumpang') {
            $p = $pm->detail($id);
            if (!$p || (int)$p['id_penumpang'] !== (int)$_SESSION['penumpang_id']) {
                $this->json(['error' => 'forbidden'], 403);
            }
        }
        $this->json(['sig' => $pm->sig($id)]);
    }
    public function driverSig(): void
    {
        if (($_SESSION['role'] ?? '') !== 'driver') {
            $this->json(['error' => 'unauthorized'], 401);
        }
        $this->json(['sig' => (new Pesanan())->sigDriver((int)$_SESSION['driver_id'])]);
    }
    public function riwayatSig(): void
    {
        if (($_SESSION['role'] ?? '') !== 'penumpang') {
            $this->json(['error' => 'unauthorized'], 401);
        }
        $this->json(['sig' => (new Pesanan())->sigPenumpang((int)$_SESSION['penumpang_id'])]);
    }
}
