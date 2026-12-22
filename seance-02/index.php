<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$lignes = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')->fetchAll();

// Un état sans équipement n'est pas renvoyé par GROUP BY : on part de 0
$totaux = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
foreach ($lignes as $ligne) {
    $totaux[$ligne['etat']] = $ligne['nombre'];
}

$titre = 'Accueil';
$page = 'accueil';
require __DIR__ . '/inc/header.php';
?>
  <div>
    <h2>Accueil</h2>
    <p>Bienvenue dans l'application de prêt de matériel.</p>
    <div class="row g-3 mb-3">
      <?php foreach ($totaux as $etat => $nombre): ?>
        <div class="col-md-4">
          <div class="card text-center">
            <div class="card-body">
              <p class="fs-2 mb-1"><?= (int) $nombre ?></p>
              <span class="badge rounded-pill text-bg-<?= couleur($etat) ?>"><?= e($etat) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
  </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
