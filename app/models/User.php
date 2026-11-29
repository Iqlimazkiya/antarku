<?php
class User extends Model
{
    public function cariPenumpang(string $identitas): ?array
    {
        return $this->one("SELECT u.*, pn.id_penumpang FROM users u
            JOIN penumpang pn ON pn.id_user = u.id_user
            WHERE u.email = ? OR u.no_telp = ? LIMIT 1", [$identitas, $identitas]);
    }
    public function cariDriver(string $kode): ?array
    {
        return $this->one("SELECT u.*, d.id_driver, d.status_verifikasi FROM users u
            JOIN driver d ON d.id_user = u.id_user
            WHERE d.kode_driver = ? LIMIT 1", [$kode]);
    }
    public function emailAda(string $email): bool
    {
        return (bool)$this->val("SELECT COUNT(*) FROM users WHERE email = ?", [$email]);
    }
    public function telpAda(string $telp): bool
    {
        return (bool)$this->val("SELECT COUNT(*) FROM users WHERE no_telp = ?", [$telp]);
    }
    // Membuat akun + profil penumpang dalam satu transaksi
    public function buatPenumpang(string $nama, string $email, string $telp, string $password): array
    {
        $this->db->beginTransaction();
        try {
            $idUser = $this->insert(
                "INSERT INTO users (nama, email, no_telp, password_hash, dibuat_pada) VALUES (?,?,?,?,?)",
                [$nama, $email, $telp, password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]
            );
            $idPenumpang = $this->insert("INSERT INTO penumpang (id_user) VALUES (?)", [$idUser]);
            $this->db->commit();
            return ['id_user' => $idUser, 'id_penumpang' => $idPenumpang];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
