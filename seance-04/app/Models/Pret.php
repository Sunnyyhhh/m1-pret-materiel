<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    //trouver par Id du pret
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    //liste complete
    public static function tous(): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //trouver par equipementId
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT *FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute([':id'=>$id]);
        return $stmt->fetchAll();
    }

    //valider valeurs
    public static function valider($valeurs): array
    {
        $erreurs = [];
        $email = $valeurs['email'];
        $emprunteur = $valeurs['emprunteur'];
        $dateSortie = $valeurs['date_sortie'];
        $dateRetour = $valeurs['date_retour'];
        $remarques = $valeurs['remarques'];
        $idChoisi = $valeurs['equipement'];

        //check si dispo
        $estDispo = Equipement::estDisponible((int) $idChoisi);

        if($estDispo === false){
            $erreurs[] = 'Equipement indisponible';
        }
        if ($emprunteur === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'e-mail n'est pas valide.";
        }
        if ($dateSortie === '' || $dateRetour === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } elseif ($dateRetour < $dateSortie) {
            $erreurs[] = 'Le retour ne peut pas être avant la sortie.';
        } elseif (strtotime($dateRetour) > strtotime("$dateSortie +14 days")) {
            $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
        }

        return $erreurs;
    }

    //enregistrer pret
    public static function enregistrer($valeurs): void
    {
        $email = $valeurs['email'];
        $emprunteur = $valeurs['emprunteur'];
        $dateSortie = $valeurs['date_sortie'];
        $dateRetour = $valeurs['date_retour'];
        $remarques = $valeurs['remarques'];
        $idChoisi = $valeurs['equipement'];

            Database::connexion()->beginTransaction();
            try {
                $insertion = Database::connexion()->prepare('INSERT INTO prets (equipement_id, email, emprunteur, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                $insertion->execute([$idChoisi, $email, $emprunteur, $dateSortie, $dateRetour, $remarques]);

                $modification = Database::connexion()->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                $modification->execute([$idChoisi]);

                Database::connexion()->commit();
            } catch (PDOException $ex) {
                Database::connexion()->rollBack();
                throw $ex;
            }
    }

    //rendre pret
    public static function rendre($id,string $dateRetour): void 
    {
        $pret = self::trouver($id);

        Database::connexion()->beginTransaction();
        try {
            $rqt_update_date_retour = Database::connexion()->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
            $rqt_update_date_retour->execute([$dateRetour, $id]);

            $rqt_update_etat = Database::connexion()->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $rqt_update_etat->execute([$pret['equipement_id']]);

            Database::connexion()->commit();
        } catch (PDOException $ex) {
            Database::connexion()->rollBack();
            throw $ex;
        }
    }


}