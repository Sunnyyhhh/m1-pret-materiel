<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $idChoisi = trim((string) (Flight::request()->query->equipement ?? ''));

            afficher('formulaire', [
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
        $donnees = Flight::request()->data;

        $valeurs = [
            'emprunteur' => trim((string) ($donnees->emprunteur ?? '')),
            'email' => trim((string) ($donnees->email ?? '')),
            'date_sortie' => trim((string) ($donnees->date_sortie ?? '')),
            'date_retour' => trim((string) ($donnees->date_retour ?? '')),
            'remarques' => trim((string) ($donnees->remarques ?? '')),
            'equipement' => trim((string) ($donnees->equipement ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            afficher('formulaire', [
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
        Flight::redirect('/equipements/' . $valeurs['equipement']);

    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);

        if (empty($pret) || !empty($pret['date_retour_effective'])) {
            erreur(404, 'Prêt introuvable ou déjà rendu.');
            return;
        }

        $erreurs = [];
        $dateRetour = Flight::request()->data->date_retour_effective ?? null;

        if ($dateRetour !== null && ($dateRetour === '' || $dateRetour < $pret['date_sortie'])) {
            $erreurs[] = 'Date de retour vide ou avant la date de sortie.';
        }

        if ($dateRetour === null || !empty($erreurs)) {
            afficher('retour', ['id' => $id, 'erreurs' => $erreurs], 'Retour emprunt');
            return;
        }

        Pret::rendre($id,$dateRetour);
        $_SESSION['flash'] = 'Retour enregistre';
        Flight::redirect('/equipements/' . $pret['equipement_id']);

    }
}