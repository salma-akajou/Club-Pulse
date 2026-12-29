<?php

require_once __DIR__ . '/../../modeles/Entrainement.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class EntrainementsControleur
{
    public function afficher()
    {
        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'entrainements' => Entrainement::lister(),
            'groupes' => Groupe::listerAvecDetails(),
        ];
    }
}
