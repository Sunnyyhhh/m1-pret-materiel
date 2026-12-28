<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees);
        ob_start();
        require RACINE . "/app/Views/$gabarit.php";
        $contenu = ob_get_clean();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require RACINE . '/app/Views/layout.php';      
    }

    protected function json(array $donnees): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], "Erreur $code");
        exit;
    }
}