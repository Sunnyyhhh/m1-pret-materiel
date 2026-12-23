<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin): string
{
    return $chemin;
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees);
    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require RACINE . '/templates/layout.php';
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    echo $message;
    exit;
}