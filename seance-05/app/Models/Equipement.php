<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    //filtre // ref ou designation
    public static function tous(string $recherche = ''): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
        $stmt->execute([':recherche'=>"%$recherche%"]);
        return $stmt->fetchAll();
    }

    //get dispo
    public static function disponibles(): array
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible'");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //estDispo
    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT * FROM equipements WHERE etat = 'Disponible' AND id = :id");
        $stmt->execute([':id'=>$id]);
        $tableau = $stmt->fetchAll();
        if(sizeof($tableau) > 0) 
        {
            return true;
        } 
        else 
        {
            return false;
        }
    }

    //compter par etat
    public static function decompte(): array
    {
        $stmt = Database::connexion()->prepare('SELECT etat, COUNT(*) FROM equipements GROUP BY etat');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
