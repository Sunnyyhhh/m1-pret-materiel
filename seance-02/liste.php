<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

    $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning']
?>

    <?php $titre = 'Équipements';
      $page = 'liste';
      include __DIR__ . '/inc/header.php';
    ?>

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

