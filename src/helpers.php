<?php
// Échappe une valeur avant de l'afficher en HTML (protection XSS)
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin = ''): string
{
    return BASE_URL . '/' . ltrim($chemin, '/');
}

function redirect(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

// Messages "flash" : affichés une seule fois après une redirection
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function getFlashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function noteEtoiles(int $note): string
{
    return str_repeat('★', $note) . str_repeat('☆', 5 - $note);
}
