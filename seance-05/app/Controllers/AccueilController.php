<?php
namespace App\Controllers;
use App\Core\Controller;
use Flight;

class AccueilController
{
    public function index(): void
    {
        afficher('accueil', [], 'Accueil');
    }   
}