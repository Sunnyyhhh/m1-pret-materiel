<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

    $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning']
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<main class="container my-4">

  <div>
    <h2>Équipements</h2>
  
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

    <div class="border rounded-3 overflow-auto">
        <table class="table table-striped table-hover">
        <thead>
            <tr>
            <th scope="col">Référence</th><th scope="col">Désignation</th><th scope="col">État</th><th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge rounded-pill text-bg-<?= e($couleurs[$eq['etat']])?>"><?= e($eq['etat'])?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        </table>
        <?php if(empty($equipements)) {?>
            <p>Aucun equipement a afficher</p>
        <?php }?>
    </div>

    <footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</main>
</body>
</html>
