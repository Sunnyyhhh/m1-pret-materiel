<?php 

    function action_accueil(): void {
        echo "Action accueil";
    }

    function action_detail(int $id): void
    {
        echo 'action_detail ' . $id;
    }

    function action_formulaire(): void {
        echo "Action formulaire";
    }

    function action_enregistrer(): void {
        echo "Action enregistrer";
    }

    function action_retour(int $id): void
    {
        echo 'Action detail ' . $id;
    }

    function action_liste(): void {
        echo "Action liste";
    }
