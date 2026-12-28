<div>
<a href="<?= url('/equipements') ?>">← Retour à la liste</a>
    <div class="card my-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h2><?= e($equipementSelectionne[0]['reference'])?> · <?= e($equipementSelectionne[0]['designation'])?></h2>
          <div><span class="badge rounded-pill text-bg-<?= e($couleurs[$equipementSelectionne[0]['etat']])?>"><?= e($equipementSelectionne[0]['etat'])?></span></div>
        </div>
        <p>Salle B12 · acheté en 2023</p>
        <?php if($equipementSelectionne[0]['etat'] === 'Disponible') {?>
          <a href="<?= url('/prets/nouveau?equipement=' . $id) ?>" class="btn btn-primary">Emprunter</a>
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
                    <form action="<?= url('/prets/' . (int) $histo['id'] . '/retour') ?>" method="post">
                      <button class="btn btn-primary btn-sm">Enregistrer retour</button>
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
