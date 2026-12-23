<?php 

    function action_accueil(): void {
        echo "Action accueil";
    }

    function action_detail(int $id): void
    {
        $pdo = connecter();

        $rqt = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
        $rqt->execute([$id]);
        $equipementSelectionne = $rqt->fetchAll();

        if (empty($equipementSelectionne)) {
            erreur(404, 'Équipement introuvable.');
        }

        $rqst = $pdo->prepare("SELECT *FROM prets where equipement_id = ? order by date_sortie desc");
        $rqst->execute([$id]);
        $historique = $rqst->fetchAll();

        $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning'];

        vue('detail', [
            'id' => $id,
            'equipementSelectionne' => $equipementSelectionne,
            'historique' => $historique,
            'couleurs' => $couleurs,
        ], 'Détail');
    }

    function afficher_formulaire(array $donnees): void
    {
        $pdo = connecter();
        $donnees['equipementsDispo'] = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible'")->fetchAll();
        vue('formulaire', $donnees, 'Nouveau prêt');
    }

    function action_formulaire(): void
    {
        $idChoisi = (int) ($_GET['equipement'] ?? 0);
        $erreurs = [];
        $emprunteur = '';
        $email = '';
        $dateSortie = '';
        $dateRetour = '';
        $remarques = '';
        afficher_formulaire(compact('idChoisi', 'erreurs', 'emprunteur', 'email', 'dateSortie', 'dateRetour', 'remarques'));
    }

    function action_enregistrer(): void {
        $pdo = connecter();

        $emprunteur = trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dateSortie = $_POST['date_sortie'] ?? '';
        $dateRetour = $_POST['date_retour'] ?? '';
        $remarques = trim($_POST['remarques'] ?? '');
        $idChoisi = (int) ($_POST['equipement'] ?? 0);

        if ($emprunteur === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'e-mail n'est pas valide.";
        }
        if ($dateSortie === '' || $dateRetour === '') {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } elseif ($dateRetour < $dateSortie) {
            $erreurs[] = 'Le retour ne peut pas être avant la sortie.';
        }

        $requete = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
        $requete->execute([$idChoisi]);
        $etat = $requete->fetchColumn();

        if ($etat !== 'Disponible') {
            $erreurs[] = "Cet equipement n'est pas disponible.";
        }

        if (empty($erreurs)) {
            $pdo->beginTransaction();
            try {
                $insertion = $pdo->prepare('INSERT INTO prets (equipement_id, email, emprunteur, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                $insertion->execute([$idChoisi, $email, $emprunteur, $dateSortie, $dateRetour, $remarques]);

                $modification = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                $modification->execute([$idChoisi]);

                $pdo->commit();
            } catch (PDOException $ex) {
                $pdo->rollBack();
                throw $ex;
            }

            $_SESSION['flash'] = 'Pret enregistre'; 
            rediriger("/equipements/$idChoisi");
        }

        afficher_formulaire(compact('idChoisi', 'erreurs', 'emprunteur', 'email', 'dateSortie', 'dateRetour', 'remarques'));
    }

    function action_retour(int $id): void
    {
        $pdo = connecter();
        $erreurs = [];
        $dateRetour = $_POST['date_retour_effective'] ?? null;

        $rqt_pret = $pdo->prepare("SELECT * FROM prets WHERE id = ? AND date_retour_effective IS NULL");
        $rqt_pret->execute([$id]);
        $pret = $rqt_pret->fetchAll();

        if (empty($pret)) {
            erreur(404, 'Prêt introuvable ou déjà rendu.');
        }

        if ($dateRetour !== null && ($dateRetour === '' || $dateRetour < $pret[0]['date_sortie'])) {
            $erreurs[] = 'Date de retour vide ou avant la date de sortie';
        }

        if ($dateRetour === null || !empty($erreurs)) {
            vue('retour', ['id' => $id, 'erreurs' => $erreurs], 'Retour emprunt');
            return;
        }

        $pdo->beginTransaction();
        try {
            $rqt_update_date_retour = $pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
            $rqt_update_date_retour->execute([$dateRetour, $id]);

            $rqt_update_etat = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $rqt_update_etat->execute([$pret[0]['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            throw $ex;
        }

        $_SESSION['flash'] = 'Retour enregistre';
        rediriger('/equipements/' . $pret[0]['equipement_id']);
    }

    function action_liste(): void {
           $pdo = connecter();

            $q = $_GET['q'] ?? '';
            $sql = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
            $sql->execute(["%$q%"]);
            $equipements = $sql->fetchAll();

            $couleurs = ['Disponible' => 'success', 'En panne' => 'danger', 'Prêté' => 'warning'];

            vue('liste', ['equipements' => $equipements, 'couleurs' => $couleurs, 'q' => $q], 'Équipements');
    }
