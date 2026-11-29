<?php
class Penumpang extends Model
{
    public function profil(int $id): ?array
    {
        return $this->one("SELECT pn.id_penumpang, pn.id_user, u.nama, u.no_telp,
            (SELECT rating_rata FROM v_rating_pengguna r WHERE r.id_user = pn.id_user) AS rating,
            (SELECT COUNT(*) FROM pesanan p WHERE p.id_penumpang = pn.id_penumpang AND p.status = 'selesai') AS total
            FROM penumpang pn JOIN users u ON u.id_user = pn.id_user WHERE pn.id_penumpang = ?", [$id]);
    }
}
