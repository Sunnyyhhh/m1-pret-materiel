<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<main class="container my-4">
<h2>Nouveau prêt</h2>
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
          <a class="nav-link" aria-current="page" href="liste.php">Équipements</a>
        </li><li class="nav-item">
          <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</div>
<form action="#" method="post">

   <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" aria-describedby="emprunteur" name="emprunteur" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" aria-describedby="email" name="email" required>
  </div>

<div class="mb-3">
  <label for="equipement" class="form-label">Équipement</label>
  <select class="form-select" id="equipement" name="equipement">
    <option value="VP-001">Vidéoprojecteur</option>
    <option value="VP-002">Câble USB-C</option>
    <option value="VP-003">Speaker</option>
  </select>
</div>

<div class="row mb-3">
  <div class="col-md">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
  </div>
  <div class="col-md">
    <label for="date_retour" class="form-label">Retour prévu</label>
    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
  </div>
</div>

<div class="mb-3">
  <label for="remarques" class="form-label">Remarques</label>
  <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
</div>

  <div class="col-12">
      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </div>

</form>

    <footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </main>
</body>
</html>
