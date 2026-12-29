<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau',[PretController::class,'formulaire']);
Flight::route('POST /prets/nouveau',[PretController::class,'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour',[PretController::class,'retour']);
Flight::route('GET /api/equipements',[EquipementController::class,'api']);
Flight::route('GET /apiDetail/equipements/@id:[0-9]+',[EquipementController::class,'apiDetail']);


Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});