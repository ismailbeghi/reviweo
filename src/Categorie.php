<?php
class Categorie
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM Categorie ORDER BY nom')->fetchAll();
    }

    public function create(string $nom): void
    {
        $st = $this->db->prepare('INSERT INTO Categorie (nom) VALUES (?)');
        $st->execute([$nom]);
    }

    public function rename(int $id, string $nom): void
    {
        $st = $this->db->prepare('UPDATE Categorie SET nom = ? WHERE id = ?');
        $st->execute([$nom, $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM Categorie WHERE id = ?');
        $st->execute([$id]);
    }
}
