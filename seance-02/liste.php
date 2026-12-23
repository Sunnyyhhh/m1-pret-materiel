<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    $q = $_GET['q'] ?? '';
    $sql = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
    $sql->execute(["%$q%"]);
    $equipements = $sql->fetchAll();

    $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning']
?>

    <?php $titre = 'Équipements';
      $page = 'liste';
      include __DIR__ . '/inc/header.php';
    ?>

    <form method="get" class="d-flex gap-2 my-3">
      <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher une désignation">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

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

     <?php include __DIR__ . '/inc/footer.php'; ?>

