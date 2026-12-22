<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$page = 'accueil';
require __DIR__ . '/inc/header.php';
?>
  <div>
    <h2>Accueil</h2>
    <p>Bienvenue dans l'application de prêt de matériel.</p>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
  </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
