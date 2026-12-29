<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur de la page d'accueil : aperçu des activités
 * et des dernières annonces publiques.
 */
class AccueilControleur
{
    public function afficher()
    {
        return [
            'activites' => Activite::lister(),
            'annonces' => Annonce::listerDernieresPubliques(2),
        ];
    }
}
