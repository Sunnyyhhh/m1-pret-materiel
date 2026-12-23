<?php 
  require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    // avoir les equipements dispo
    $equipementsDispo = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'")->fetchAll();

    //recuperer l'id preselectionne
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    
    //charger donnees sur cet element
    $rqt = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
    $rqt->execute([$id]);
    $equipementSelectionne = $rqt->fetchAll();

    if (empty($equipementSelectionne)) {
        http_response_code(404);
        exit('Equipement introuvable <a href="liste.php">Retour à la liste</a>');
    }
    //couleurs piles
    $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning'];

    //historique des prets concernant un materiel
    $rqst = $pdo->prepare("SELECT *FROM prets where equipement_id = ? order by date_sortie desc");
    $rqst->execute([$id]);
    $historique = $rqst->fetchAll();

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
    <div class="card my-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h2><?= e($equipementSelectionne[0]['reference'])?> · <?= e($equipementSelectionne[0]['designation'])?></h2>
          <div><span class="badge rounded-pill text-bg-<?= e($couleurs[$equipementSelectionne[0]['etat']])?>"><?= e($equipementSelectionne[0]['etat'])?></span></div>
        </div>
        <p>Salle B12 · acheté en 2023</p>
        <?php if($equipementSelectionne[0]['etat'] === 'Disponible') {?>
          <a href="formulaire.php?equipement=<?php echo $id ?>" class="btn btn-primary">Emprunter</a>
        <?php }?>
      </div>
    </div>
    <h3>Historique des prêts</h3>
    <div>
      <?php if(!empty($historique)) {?>
        <ul>
          <?php foreach($historique as $histo) {?>
            <li><?= e($histo['emprunteur']) ?>· <?= e($histo['date_sortie'])?> <?php if($histo['date_retour_effective']) {?>→ <?= e($histo['date_retour_effective'])?><?php }?></li>
          <?php }?>
        </ul>
      <?php }?>
      <?php if(empty($historique)){?>
        <p>Aucun historique pour l'emprunt de ce materiel</p>
      <?php }?>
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
