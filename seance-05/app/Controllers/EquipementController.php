<?php
namespace App\Controllers;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $stmt = Equipement::tous($q);
        afficher('liste', ['equipements' => $stmt,'q' => $q,'couleurs' => ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning'],], 'Équipements');
    }

    public function detail(string $id): void 
    {
        $equipement = Equipement::trouver($id);

        if(empty($equipement)){
            erreur(404,'Equipement introuvable');
            return;
        }

        $historique_pret = Pret::deEquipement($id);

        afficher('detail',['equipementSelectionne'=>[$equipement],'historique'=>$historique_pret,'id'=>$id,'couleurs' => ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning']],'Details');
    }
    public function api(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        Flight::json(Equipement::tous($q));
    }
   
    public function apiDetail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if(empty($equipement)){
            Flight::json(['message' => 'Identifiant inconnu / equipement non trouve'], 404);
            return;
        }

        Flight::json($equipement);
    }
}