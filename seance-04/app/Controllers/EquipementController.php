<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void {
        $q = $this->requete->get('q');
        $stmt = Equipement::tous($q);
        $this->vue('liste', ['equipements' => $stmt,'q' => $q,'couleurs' => ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning'],], 'Équipements');
    }

    public function detail(int $id): void 
    {
        $equipement = Equipement::trouver($id);

        if(empty($equipement)){
            $this->erreur(404,'Equipement introuvable');
            return;
        }

        $historique_pret = Pret::deEquipement($id);

        $this->vue('detail',['equipementSelectionne'=>[$equipement],'historique'=>$historique_pret,'id'=>$id,'couleurs' => ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning']],'Details');
    }
    public function api(): void
    {
        $this->json(Equipement::tous($this->requete->get('q')));
    }
}