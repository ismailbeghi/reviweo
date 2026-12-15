<?php
// Gestion de la session, des rôles et de la protection CSRF.
class Auth
{
    public const UTILISATEUR = 0;
    public const CRITIQUE    = 1;
    public const ADMIN       = 2;

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true); // évite la fixation de session
        $_SESSION['user'] = [
            'id'     => (int) $user['id'],
            'pseudo' => $user['pseudo'],
            'role'   => (int) $user['role'],
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    // Met à jour le rôle depuis la BDD ; déconnecte si le compte n'existe plus
    public static function refresh(): void
    {
        if (!self::check()) {
            return;
        }
        $user = (new User())->findById($_SESSION['user']['id']);
        if ($user === null) {
            self::logout();
            self::start();
            return;
        }
        $_SESSION['user']['role']   = (int) $user['role'];
        $_SESSION['user']['pseudo'] = $user['pseudo'];
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): int
    {
        return $_SESSION['user']['id'] ?? 0;
    }

    public static function hasRole(int $role): bool
    {
        return self::check() && $_SESSION['user']['role'] >= $role;
    }

    // À appeler en haut des pages protégées
    public static function requireRole(int $role): void
    {
        if (!self::check()) {
            flash('warning', 'Connecte-toi pour accéder à cette page.');
            redirect('login.php');
        }
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit('Accès refusé : tu n\'as pas les droits nécessaires.');
        }
    }

    // --- CSRF : empêche un autre site de soumettre un formulaire à ta place
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf" value="' . self::csrfToken() . '">';
    }

    public static function csrfCheck(): void
    {
        $envoye = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals(self::csrfToken(), $envoye)) {
            http_response_code(419);
            exit('Jeton de sécurité invalide. Recharge la page.');
        }
    }
}
