<?php 
    require __DIR__ . '/inc/db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Methode non autorisee <a href="liste.php">Retour à la liste</a>');
    }

    $pdo = connecter();

    $id = $_POST['id'] ?? '';
    $erreurs = [];

    //chercher le pret 
    $rqt_pret = $pdo->prepare("SELECT * FROM prets WHERE id = ? AND date_retour_effective IS NULL");
    $rqt_pret->execute([$id]);
    $pret = $rqt_pret->fetchAll();

    if (empty($pret)) {
        http_response_code(404);
        exit('Pret introuvable ou deja rendu <a href="liste.php">Retour à la liste</a>');
    }

    //rechercher l'equipement
    $rqt_equipement = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
    $rqt_equipement->execute([$pret[0]['equipement_id']]);
    $equipement = $rqt_equipement->fetchAll();

    //requete update date retour 
    $rqt_update_date_retour = $pdo->prepare("UPDATE prets set date_retour_effective = ? where id = ?");

    //requete update etat 
    $rqt_update_etat = $pdo->prepare("UPDATE equipements set etat = 'Disponible' where id = ?");

    //rendre 
    if (isset($_POST['date_retour_effective'])) {
        $pret_unit = $pret[0];
        $equipement_unit = $equipement[0];
        $dateRetour = $_POST['date_retour_effective'];

        if($dateRetour === '' || $dateRetour < $pret_unit['date_sortie']){
            $erreurs[] = "Date de retour vide ou avant la date de sortie";
        }

        if(empty($erreurs)){
            $pdo->beginTransaction();
            try {
                //update date 
                $rqt_update_date_retour->execute([$dateRetour,$pret_unit['id']]);

                //update etat
                $rqt_update_etat->execute([$equipement_unit['id']]);

                $pdo->commit();
            } catch (PDOException $ex) {
                $pdo->rollBack();
                throw $ex;
            }

            header('Location: detail.php?id=' . $equipement_unit['id']);
            exit;
        }

    }

?>

<?php 
      $titre = 'Retour emprunt';
      $page = 'retour';
      include __DIR__ . '/inc/header.php';
?>

<div class="rendu">
    <?php foreach($erreurs as $err) {?>
        <p class="alert alert-danger"><?= e($err) ?></p>
    <?php }?>
    <form action="retour.php" method="post">
        <h4>Rendre un equipement</h4>
        <input type="hidden" name="id" value="<?= (int) $pret[0]['id'] ?>">
        <p>
            <label for="date_retour_effective">Date retour effective : </label>
            <input type="date" class="form-control" id="date_retour_effective" name="date_retour_effective" required>
        </p>
        <p>
            <button type="submit" class="btn btn-primary">Retourner</button>
        </p>
    </form>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>