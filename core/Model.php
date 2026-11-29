<?php
abstract class Model
{
    protected PDO $db;
    public function __construct()
    {
        $this->db = Database::pdo();
    }
    protected function all(string $sql, array $p = []): array
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s->fetchAll();
    }
    protected function one(string $sql, array $p = []): ?array
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        $r = $s->fetch();
        return $r ?: null;
    }
    protected function val(string $sql, array $p = [])
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s->fetchColumn();
    }
    protected function run(string $sql, array $p = []): int
    {
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s->rowCount();
    }
    protected function insert(string $sql, array $p = []): int
    {
        $this->run($sql, $p);
        return (int)$this->db->lastInsertId();
    }
}
