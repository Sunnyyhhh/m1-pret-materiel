<?php
define('DB_FILE', ':memory:');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$total = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $total, $echecs;
    $total++;

    if ($condition) {
        echo "OK     $message\n";
    } else {
        $echecs++;
        echo "ÉCHEC  $message\n";
    }
}

verifier(count(Equipement::tous()) === 4, 'La liste contient 4 équipements');
verifier(count(Equipement::tous('Rasp')) === 1, 'La recherche Rasp trouve 1 équipement');
verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'Équipement 1 trouvé');
verifier(Equipement::trouver(999) === false, 'Équipement 999 introuvable');
verifier(count(Equipement::disponibles()) === 2, '2 équipements disponibles');
verifier(Equipement::estDisponible(2) === false, 'Équipement 2 non disponible');

$valeurs = [
    'emprunteur' => 'Test',
    'email' => 'test@example.com',
    'date_sortie' => '2027-01-04',
    'date_retour' => '2027-01-08',
    'remarques' => '',
    'equipement' => '1',
];
verifier(Pret::valider($valeurs) === [], 'Un prêt correct est accepté');

$mauvaisEmail = $valeurs;
$mauvaisEmail['email'] = 'toto';
verifier(count(Pret::valider($mauvaisEmail)) === 1, 'Un e-mail faux est refusé');

$dejaPrete = $valeurs;
$dejaPrete['equipement'] = '2';
verifier(count(Pret::valider($dejaPrete)) === 1, 'Un équipement déjà prêté est refusé');

$tropLong = $valeurs;
$tropLong['date_retour'] = '2027-01-24';
verifier(count(Pret::valider($tropLong)) === 1, 'Un prêt de 20 jours est refusé');

Pret::enregistrer($valeurs);
verifier(Equipement::estDisponible(1) === false, 'Après le prêt, l\'équipement 1 est prêté');

$pret = Pret::deEquipement(1)[0];
Pret::rendre($pret['id'], '2027-01-08');
verifier(Equipement::estDisponible(1) === true, 'Après le retour, il est disponible');

echo "\n" . ($total - $echecs) . " / $total réussies\n";
exit($echecs === 0 ? 0 : 1);