<?php
class Ulasan extends Model
{
    public function sudahAda(int $idPesanan, int $idPemberi): bool
    {
        return (bool)$this->val("SELECT COUNT(*) FROM ulasan WHERE id_pesanan = ? AND id_pemberi = ?", [$idPesanan, $idPemberi]);
    }
    public function simpan(int $idPesanan, int $idPemberi, int $idPenerima, int $skor, ?string $komentar): void
    {
        $this->run(
            "INSERT INTO ulasan (id_pesanan, id_pemberi, id_penerima, skor, komentar, dibuat_pada) VALUES (?,?,?,?,?,?)",
            [$idPesanan, $idPemberi, $idPenerima, $skor, $komentar ?: null, date('Y-m-d H:i:s')]
        );
    }
}
