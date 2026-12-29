<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/style.css" rel="stylesheet">
</head>
<body>
<main class="container my-4">
  <h2><?= e($titre) ?></h2>

<div class="bar">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Accueil-LogoImg</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
        </li><li class="nav-item">
          <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
  <div>
    <button type="button" id="btn-theme" class="btn btn-outline-secondary btn-sm">Thème clair</button>
  </div>
</nav>
</div>
<?php if ($flash): ?>
  <p class="alert alert-success"><?= e($flash) ?></p>
<?php endif; ?>
<?= $contenu ?>
<footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
</footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/theme.js"></script>
</main>
</body>
</html>