<?php 
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipementsDispo = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'")->fetchAll();
  $idChoisi = (int) ($_GET['equipement'] ?? 0);

  $erreurs = [];
  $emprunteur = '';
  $email = '';
  $dateSortie = '';
  $dateRetour = '';
  $remarques = '';

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $emprunteur = trim($_POST['emprunteur'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $dateSortie = $_POST['date_sortie'] ?? '';
      $dateRetour = $_POST['date_retour'] ?? '';
      $remarques = trim($_POST['remarques'] ?? '');
      $idChoisi = (int) ($_POST['equipement'] ?? 0);

      if ($emprunteur === '') {
          $erreurs[] = 'Le nom est obligatoire.';
      }
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $erreurs[] = "L'e-mail n'est pas valide.";
      }
      if ($dateSortie === '' || $dateRetour === '') {
          $erreurs[] = 'Les deux dates sont obligatoires.';
      } elseif ($dateRetour < $dateSortie) {
          $erreurs[] = 'Le retour ne peut pas être avant la sortie.';
      }

      $requete = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
      $requete->execute([$idChoisi]);
      $etat = $requete->fetchColumn();

      if ($etat !== 'Disponible') {
          $erreurs[] = "Cet equipement n'est pas disponible.";
      }

      if (empty($erreurs)) {
          $pdo->beginTransaction();
          try {
              $insertion = $pdo->prepare('INSERT INTO prets (equipement_id, email, emprunteur, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
              $insertion->execute([$idChoisi, $email, $emprunteur, $dateSortie, $dateRetour, $remarques]);

              $modification = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
              $modification->execute([$idChoisi]);

              $pdo->commit();
          } catch (PDOException $ex) {
              $pdo->rollBack();
              throw $ex;
          }

          header("Location: detail.php?id=$idChoisi");
          exit;
      }
  }

  
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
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
<form action="#" method="post" novalidate>

  <?php if(!empty($erreurs)) {?>
    <div class="alert alert-danger">
      <h6>Erreur de soumission formulaire</h6>
      <ul class="mb-0">
        <?php foreach($erreurs as $err){?>
          <li><?= e($err) ?></li>
        <?php }?>
      </ul>
    </div>
  <?php }?>

   <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" aria-describedby="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" aria-describedby="email" name="email" value="<?= e($email) ?>" required>
  </div>

<div class="mb-3">
  <label for="equipement" class="form-label">Équipement</label>
  <select class="form-select" id="equipement" name="equipement">
    <?php foreach ($equipementsDispo as $eq): ?>
      <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] === $idChoisi ? 'selected' : '' ?>>
        <?= e($eq['designation']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  
</div>

<div class="row mb-3">
  <div class="col-md">
    <label for="date_sortie" class="form-label">Date de sortie</label>
    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($dateSortie) ?>" required>
  </div>
  <div class="col-md">
    <label for="date_retour" class="form-label">Retour prévu</label>
    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($dateRetour) ?>" required>
  </div>
</div>

<div class="mb-3">
  <label for="remarques" class="form-label">Remarques</label>
  <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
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