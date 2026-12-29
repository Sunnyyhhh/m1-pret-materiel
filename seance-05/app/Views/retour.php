<div class="rendu">
    <?php foreach($erreurs as $err) {?>
        <p class="alert alert-danger"><?= e($err) ?></p>
    <?php }?>
    <form action="<?= url('/prets/' . (int) $id . '/retour') ?>" method="post">
        <h4>Rendre un equipement</h4>
        <p>
            <label for="date_retour_effective">Date retour effective : </label>
            <input type="date" name="date_retour_effective" id="date_retour_effective">
        </p>
        <p>
            <button type="submit" class="btn btn-primary">Retourner</button>
        </p>
    </form>
</div>