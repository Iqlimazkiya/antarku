<?php
class Penawaran extends Model
{
    public function find(int $id): ?array
    {
        return $this->one("SELECT * FROM penawaran WHERE id_penawaran = ?", [$id]);
    }
    // Semua tawaran suatu pesanan yang masih menunggu jawaban, dari pihak tertentu
    public function menunggu(int $idPesanan, string $pengaju): array
    {
        return $this->all("SELECT * FROM penawaran WHERE id_pesanan = ? AND pengaju = ? AND status = 'menunggu'
            ORDER BY id_penawaran", [$idPesanan, $pengaju]);
    }
    public function terakhirOleh(int $idPesanan, int $idDriver, string $pengaju): ?array
    {
        return $this->one("SELECT * FROM penawaran WHERE id_pesanan = ? AND id_driver = ? AND pengaju = ?
            ORDER BY id_penawaran DESC LIMIT 1", [$idPesanan, $idDriver, $pengaju]);
    }
    public function terakhir(int $idPesanan, int $idDriver): ?array
    {
        return $this->one("SELECT * FROM penawaran WHERE id_pesanan = ? AND id_driver = ?
            ORDER BY id_penawaran DESC LIMIT 1", [$idPesanan, $idDriver]);
    }
    // Membuat tawaran baru dan menggantikan tawaran lama yang masih menunggu (antara driver yang sama dan pesanan yang sama)
    public function kirim(int $idPesanan, int $idDriver, string $pengaju, int $nominal): int
    {
        $this->run(
            "UPDATE penawaran SET status = 'digantikan' WHERE id_pesanan = ? AND id_driver = ? AND status = 'menunggu'",
            [$idPesanan, $idDriver]
        );
        $this->run(
            "UPDATE pesanan SET status = 'negosiasi' WHERE id_pesanan = ? AND status = 'mencari_driver' AND id_driver IS NULL",
            [$idPesanan]
        );
        return $this->insert("INSERT INTO penawaran (id_pesanan, id_driver, pengaju, nominal, status, dibuat_pada)
            VALUES (?,?,?,?, 'menunggu', ?)", [$idPesanan, $idDriver, $pengaju, $nominal, date('Y-m-d H:i:s')]);
    }
    public function setStatus(int $id, string $status): void
    {
        $this->run("UPDATE penawaran SET status = ? WHERE id_penawaran = ?", [$status, $id]);
    }
}
