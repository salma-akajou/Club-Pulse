<?php

require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class DetailGroupeControleur
{
    public function afficher()
    {
        $idGroupe = (int) ($_GET['id'] ?? 0);
        $groupe = $idGroupe !== 0 ? Groupe::trouverParId($idGroupe) : null;

        if ($groupe === null) {
            return null;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'groupe' => $groupe,
            'activite' => Activite::trouverParId((int) $groupe['id_activite']),
            'membres' => Groupe::listerMembres($idGroupe),
        ];
    }
}
