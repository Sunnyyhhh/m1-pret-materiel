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
    <h2>Équipements</h2>
    <div class="border rounded-3 overflow-auto">
    <table class="table table-striped table-hover">
    <thead>
        <tr>
        <th scope="col">Référence</th><th scope="col">Désignation</th><th scope="col">État</th><th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <tr>
        <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
          <td>
            <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color: rgb(255, 255, 255);">
            <a href="detail.php">Voir</a>
            </button>
        </td>
        </tr>
        <tr>
        <td>VP-002</td><td>Câble USB-C</td><td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
          <td>
            <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color: rgb(255, 255, 255);">
            <a href="detail.php">Voir</a>
            </button>
          </td>
        </tr>
        <tr>
        <td>VP-003</td><td>Speaker</td><td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
          <td>
            <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color: rgb(255, 255, 255);">
            <a href="detail.php">Voir</a>
            </button>
        </td>
        </tr>
    </tbody>
    </table>
    </div>
    </div>

    <footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</main>
</body>
</html>
