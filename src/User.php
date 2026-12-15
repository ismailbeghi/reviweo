<?php
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(string $pseudo, string $email, string $motDePasse, int $role = Auth::UTILISATEUR): int
    {
        $st = $this->db->prepare('INSERT INTO User (pseudo, email, password, role) VALUES (?, ?, ?, ?)');
        // password_hash : le mot de passe n'est JAMAIS stocké en clair
        $st->execute([$pseudo, $email, password_hash($motDePasse, PASSWORD_DEFAULT), $role]);
        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM User WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM User WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public function exists(string $pseudo, string $email): bool
    {
        $st = $this->db->prepare('SELECT 1 FROM User WHERE pseudo = ? OR email = ?');
        $st->execute([$pseudo, $email]);
        return (bool) $st->fetchColumn();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT u.*, (SELECT COUNT(*) FROM Critique c WHERE c.id_user = u.id) AS nb_critiques
             FROM User u ORDER BY u.role DESC, u.pseudo'
        )->fetchAll();
    }

    public function updateRole(int $id, int $role): void
    {
        $st = $this->db->prepare('UPDATE User SET role = ? WHERE id = ?');
        $st->execute([$role, $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM User WHERE id = ?');
        $st->execute([$id]);
    }
}
