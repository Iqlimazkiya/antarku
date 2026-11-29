<?php
class Saldo extends Model
{
    public function saldo(int $idDriver): int
    {
        return (int)$this->val("SELECT saldo FROM v_saldo_driver WHERE id_driver = ?", [$idDriver]);
    }
    public function mutasi(int $idDriver, int $limit = 30): array
    {
        $limit = max(1, $limit);
        return $this->all("SELECT * FROM transaksi_saldo WHERE id_driver = ? ORDER BY dibuat_pada DESC, id_transaksi DESC LIMIT $limit", [$idDriver]);
    }
    public function tarik(int $idDriver, int $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo($idDriver)) {
            return false;
        }
        $this->run(
            "INSERT INTO transaksi_saldo (id_driver, id_pesanan, jenis, jumlah, dibuat_pada) VALUES (?, NULL, 'penarikan', ?, ?)",
            [$idDriver, $jumlah, date('Y-m-d H:i:s')]
        );
        return true;
    }
}
