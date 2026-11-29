<?php
class Layanan extends Model
{
    public function utama(): array
    {
        return $this->one("SELECT * FROM jenis_layanan ORDER BY id_layanan LIMIT 1");
    }
}
