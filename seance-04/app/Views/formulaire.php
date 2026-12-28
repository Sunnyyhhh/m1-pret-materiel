<form action="<?= url('/prets/nouveau') ?>" method="post" novalidate>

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