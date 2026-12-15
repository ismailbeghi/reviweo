<?php
class Critique
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Requête de base : critique + auteur + nb de likes + catégories + "j'ai liké ?"
    private function baseSelect(): string
    {
        return "SELECT c.*, u.pseudo AS auteur,
                (SELECT COUNT(*) FROM `Like` l WHERE l.id_critique = c.id) AS nb_likes,
                (SELECT COUNT(*) FROM `Like` l2 WHERE l2.id_critique = c.id AND l2.id_user = :uid) AS liked,
                (SELECT GROUP_CONCAT(ca.nom ORDER BY ca.nom SEPARATOR ', ')
                   FROM Critique_Categorie cc JOIN Categorie ca ON ca.id = cc.id_categorie
                  WHERE cc.id_critique = c.id) AS categories
                FROM Critique c JOIN User u ON u.id = c.id_user";
    }

    // Listing avec filtres (recherche texte + catégorie). Les épinglées passent en premier.
    public function search(string $q = '', int $categorie = 0, int $uid = 0, ?int $idUser = null): array
    {
        $sql = $this->baseSelect() . ' WHERE 1 = 1';
        $params = [':uid' => $uid];

        if ($q !== '') {
            $sql .= ' AND (c.titre LIKE :q1 OR c.contenu LIKE :q2)';
            $params[':q1'] = $params[':q2'] = '%' . $q . '%';
        }
        if ($categorie > 0) {
            $sql .= ' AND EXISTS (SELECT 1 FROM Critique_Categorie x
                                   WHERE x.id_critique = c.id AND x.id_categorie = :cat)';
            $params[':cat'] = $categorie;
        }
        if ($idUser !== null) {
            $sql .= ' AND c.id_user = :auteur';
            $params[':auteur'] = $idUser;
        }
        $sql .= ' ORDER BY c.epingle DESC, c.date_creation DESC, c.id DESC';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id, int $uid = 0): ?array
    {
        $st = $this->db->prepare($this->baseSelect() . ' WHERE c.id = :id');
        $st->execute([':uid' => $uid, ':id' => $id]);
        return $st->fetch() ?: null;
    }

    // IDs des catégories d'une critique (pour pré-cocher le formulaire)
    public function categorieIds(int $id): array
    {
        $st = $this->db->prepare('SELECT id_categorie FROM Critique_Categorie WHERE id_critique = ?');
        $st->execute([$id]);
        return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
    }

    public function create(int $idUser, string $titre, string $contenu, int $note, array $categories): int
    {
        $this->db->beginTransaction(); // tout réussit ou rien n'est enregistré
        try {
            $st = $this->db->prepare(
                'INSERT INTO Critique (titre, contenu, note, date_creation, id_user) VALUES (?, ?, ?, CURDATE(), ?)'
            );
            $st->execute([$titre, $contenu, $note, $idUser]);
            $id = (int) $this->db->lastInsertId();
            $this->setCategories($id, $categories);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $id, string $titre, string $contenu, int $note, array $categories): void
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('UPDATE Critique SET titre = ?, contenu = ?, note = ? WHERE id = ?');
            $st->execute([$titre, $contenu, $note, $id]);
            $this->setCategories($id, $categories);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function setCategories(int $id, array $categories): void
    {
        $this->db->prepare('DELETE FROM Critique_Categorie WHERE id_critique = ?')->execute([$id]);
        $st = $this->db->prepare('INSERT INTO Critique_Categorie (id_critique, id_categorie) VALUES (?, ?)');
        foreach (array_unique($categories) as $idCat) {
            $st->execute([$id, $idCat]);
        }
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM Critique WHERE id = ?')->execute([$id]);
    }

    public function setPinned(int $id, bool $epingle): void
    {
        $this->db->prepare('UPDATE Critique SET epingle = ? WHERE id = ?')->execute([(int) $epingle, $id]);
    }

    // Statistiques du tableau de bord d'un critique
    public function stats(int $idUser): array
    {
        $st = $this->db->prepare(
            "SELECT COUNT(*) AS nb_critiques,
                    COALESCE(ROUND(AVG(note), 1), 0) AS note_moyenne,
                    COALESCE(SUM((SELECT COUNT(*) FROM `Like` l WHERE l.id_critique = c.id)), 0) AS total_likes
             FROM Critique c WHERE c.id_user = ?"
        );
        $st->execute([$idUser]);
        return $st->fetch();
    }
}
