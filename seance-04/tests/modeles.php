<?php
define('DB_FILE', ':memory:');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$total = 0;
$echecs = 0;

function verifier(string $nom, bool $condition): void
{
    global $total, $echecs;
    $total++;

    if ($condition) {
        echo "OK     $nom\n";
    } else {
        $echecs++;
        echo "ECHEC  $nom\n";
    }
}

verifier('La liste contient 4 équipements', count(Equipement::tous()) === 4);
verifier('Équipement 2 non disponible', Equipement::estDisponible(2) === false);
verifier('Équipement 999 introuvable', Equipement::trouver(999) === false);
verifier('La recherche Rasp trouve 1 équipement', count(Equipement::tous('Rasp')) === 1);
verifier('2 équipements disponibles', count(Equipement::disponibles()) === 2);

$valeurs = [
    'emprunteur' => 'Test',
    'email' => 'test@example.com',
    'date_sortie' => '2027-01-04',
    'date_retour' => '2027-01-08',
    'remarques' => '',
    'equipement' => '1',
];

verifier('Un prêt correct est accepté', Pret::valider($valeurs) === []);

$mauvaisEmail = $valeurs;
$mauvaisEmail['email'] = 'toto';
verifier('Un e-mail faux est refusé', count(Pret::valider($mauvaisEmail)) === 1);

$dejaPrete = $valeurs;
$dejaPrete['equipement'] = '2';
verifier('Un équipement déjà prêté est refusé', count(Pret::valider($dejaPrete)) === 1);

Pret::enregistrer($valeurs);
verifier('Après le prêt, l\'équipement 1 est prêté', Equipement::estDisponible(1) === false);

$pret = Pret::deEquipement(1)[0];
Pret::rendre($pret['id'], '2027-01-08');
verifier('Après le retour, il est disponible', Equipement::estDisponible(1) === true);

echo "\n" . ($total - $echecs) . " / $total réussies\n";
exit($echecs === 0 ? 0 : 1);