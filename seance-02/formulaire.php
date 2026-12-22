<?php
require __DIR__ . '/inc/db.php';

// Lit un champ du formulaire, vide s'il est absent
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function date_valide(string $texte): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $texte);
    return $date && $date->format('Y-m-d') === $texte;
}

$pdo = connecter();
$erreurs = [];

$emprunteur = champ('emprunteur');
$email = champ('email');
$date_sortie = champ('date_sortie');
$date_retour = champ('date_retour');
$remarques = champ('remarques');
$equipement = (int) champ('equipement');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }
    if (!date_valide($date_sortie)) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!date_valide($date_retour)) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if (date_valide($date_sortie) && date_valide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }

    $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$equipement]);
    if (!$requete->fetch()) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if (!$erreurs) {
        $pdo->beginTransaction();
        try {
            $requete = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                                      VALUES (?, ?, ?, ?, ?, ?)');
            $requete->execute([$equipement, $emprunteur, $email, $date_sortie, $date_retour, $remarques === '' ? null : $remarques]);

            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $requete->execute([$equipement]);
            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }

        header('Location: detail.php?id=' . $equipement);
        exit;
    }
} else {
    $equipement = (int) ($_GET['equipement'] ?? 0);
}

$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>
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
<?php if ($erreurs): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="formulaire.php" method="post">

  <div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
  </div>

  <div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select class="form-select" id="equipement" name="equipement" required>
      <option value="">Choisir un équipement</option>
      <?php foreach ($disponibles as $eq): ?>
        <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $equipement ? 'selected' : '' ?>>
          <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="row mb-3">
    <div class="col-md">
      <label for="date_sortie" class="form-label">Date de sortie</label>
      <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
    </div>
    <div class="col-md">
      <label for="date_retour" class="form-label">Retour prévu</label>
      <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
    </div>
  </div>

  <div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($remarques) ?></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

</form>

    <footer class="border-top text-center text-body-secondary py-3">
    <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </main>
</body>
</html>
