<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([$id]);
$eq = $requete->fetch();

if ($eq) {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<main class="container my-4">
  <div>
    <h1>Prêt de matériel</h1>
</div>
<div class="bar">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="index.php">Accueil-LogoImg</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
        </li><li class="nav-item">
          <a class="nav-link" aria-current="page" href="formulaire.php">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
  <div>
    <button type="button" id="btn-theme" class="btn btn-outline-secondary btn-sm">Thème clair</button>
  </div>
</nav>
</div>

  <div>
    <a href="liste.php">← Retour à la liste</a>
    <?php if (!$eq): ?>
      <div class="alert alert-danger my-3">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card my-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <h2><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h2>
            <div><span class="badge rounded-pill text-bg-<?= couleur($eq['etat']) ?>"><?= e($eq['etat']) ?></span></div>
          </div>
          <?php if ($eq['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $eq['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>
      <h3>Historique des prêts</h3>
      <?php if (!$prets): ?>
        <p>Aucun prêt</p>
      <?php endif; ?>
      <ul>
        <?php foreach ($prets as $pret): ?>
          <li>
            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective']): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

    <footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</main>
</body>
</html>
