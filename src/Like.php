<?php
class Like
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // Like si pas encore liké, sinon unlike. Retourne l'état et le nouveau total.
    public function toggle(int $idUser, int $idCritique): array
    {
        $st = $this->db->prepare('SELECT 1 FROM `Like` WHERE id_user = ? AND id_critique = ?');
        $st->execute([$idUser, $idCritique]);

        if ($st->fetchColumn()) {
            $this->db->prepare('DELETE FROM `Like` WHERE id_user = ? AND id_critique = ?')
                     ->execute([$idUser, $idCritique]);
            $liked = false;
        } else {
            $this->db->prepare('INSERT INTO `Like` (id_user, id_critique) VALUES (?, ?)')
                     ->execute([$idUser, $idCritique]);
            $liked = true;
        }

        $count = $this->db->prepare('SELECT COUNT(*) FROM `Like` WHERE id_critique = ?');
        $count->execute([$idCritique]);
        return ['liked' => $liked, 'count' => (int) $count->fetchColumn()];
    }
}
