<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $idChoisi = $this->requete->get('equipement');

            $this->vue('formulaire', [
                'erreurs' => [],
                'emprunteur' => '',
                'email' => '',
                'dateSortie' => '',
                'dateRetour' => '',
                'remarques' => '',
                'idChoisi' => $idChoisi,
                'equipementsDispo' => Equipement::disponibles(),
            ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie'=> $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
            'equipement' => $this->requete->post('equipement')
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $this->vue('formulaire', [
                'erreurs' => $erreurs,
                'emprunteur' => $valeurs['emprunteur'],
                'email' => $valeurs['email'],
                'dateSortie' => $valeurs['date_sortie'],
                'dateRetour' => $valeurs['date_retour'],
                'remarques' => $valeurs['remarques'],
                'idChoisi' => $valeurs['equipement'],
                'equipementsDispo' => Equipement::disponibles(),
            ], 'Nouveau prêt');
            return;
        }

        Pret::enregistrer($valeurs);
        $_SESSION['flash'] = 'Prêt enregistré.';
        $this->rediriger('/equipements/' . $valeurs['equipement']);

    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);

        if (empty($pret) || !empty($pret['date_retour_effective'])) {
            $this->erreur(404, 'Prêt introuvable ou déjà rendu.');
            return;
        }

        $erreurs = [];
        $dateRetour = $_POST['date_retour_effective'] ?? null;

        if ($dateRetour !== null && ($dateRetour === '' || $dateRetour < $pret['date_sortie'])) {
            $erreurs[] = 'Date de retour vide ou avant la date de sortie.';
        }

        if ($dateRetour === null || !empty($erreurs)) {
            $this->vue('retour', ['id' => $id, 'erreurs' => $erreurs], 'Retour emprunt');
            return;
        }

        Pret::rendre($id,$dateRetour);
        $_SESSION['flash'] = 'Retour enregistre';
        $this->rediriger('/equipements/' . $pret['equipement_id']);

    }
}