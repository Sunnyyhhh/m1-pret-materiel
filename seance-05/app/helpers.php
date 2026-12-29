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

function afficher(string $gabarit, array $donnees, string $titre): void
{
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