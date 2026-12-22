<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([$id]);
$eq = $requete->fetch();

if ($eq) {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    http_response_code(404);
}

$titre = 'Détail';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <div>
    <a href="liste.php">← Retour à la liste</a>
    <?php if (!$eq): ?>
      <div class="alert alert-danger my-3">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card my-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <h2><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></h2>
            <div><span class="badge rounded-pill text-bg-<?= couleur($eq['etat']) ?>"><?= e($eq['etat']) ?></span></div>
          </div>
          <?php if ($eq['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $eq['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>
      <h3>Historique des prêts</h3>
      <?php if (!$prets): ?>
        <p>Aucun prêt</p>
      <?php endif; ?>
      <ul>
        <?php foreach ($prets as $pret): ?>
          <li>
            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective']): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
