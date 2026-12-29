<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la page "Mon groupe".
 */
class MonGroupeControleur
{
    public function afficher()
    {
        $utilisateur = Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']);
        $groupe = Groupe::trouverParId((int) $utilisateur['id_groupe']);
        $activite = Activite::trouverParId((int) $groupe['id_activite']);

        return [
            'utilisateur' => $utilisateur,
            'groupe' => $groupe,
            'activite' => $activite,
        ];
    }
}
