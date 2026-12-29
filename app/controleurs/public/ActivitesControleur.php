<?php

require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la liste des activités sportives.
 */
class ActivitesControleur
{
    public function afficher()
    {
        return [
            'activites' => Activite::lister(),
        ];
    }
}
