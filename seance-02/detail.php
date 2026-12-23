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

    <?php 
      $titre = 'Détail';
      $page = 'liste';
      include __DIR__ . '/inc/header.php';
    ?>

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
            <li>
              <p><?= e($histo['emprunteur']) ?>· <?= e($histo['date_sortie'])?><?php if($histo['date_retour_effective']) {?>→ <?= e($histo['date_retour_effective'])?><?php }?>
                <?php if($histo['date_retour_effective'] === null){?>
                    <form action = "retour.php" method="post">
                      <input type="hidden" value="<?= e($histo['id']) ?>" name="id">
                      <button class="btn btn-primary">Enregistrer retour</button>
                    </form>
                <?php }?>
              </p>
            </li>
          <?php }?>
        </ul>
      <?php }?>
      <?php if(empty($historique)){?>
        <p>Aucun historique pour l'emprunt de ce materiel</p>
      <?php }?>
    </div>
  </div>

       <?php include __DIR__ . '/inc/footer.php'; ?>
