<?php
function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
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

function afficher(string $gabarit, array $donnees, string $titre): void
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre, 'flash' => null]);
}

function erreur(int $code, string $message): void
{
    Flight::response()->status($code);
    afficher('erreur', ['message' => $message], "Erreur $code");
    Flight::response()->send();
    exit;
}