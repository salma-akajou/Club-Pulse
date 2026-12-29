<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Groupe.php';

/*
 * Contrôleur du détail d'une activité : présentation et groupes proposés.
 */
class DetailActiviteControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $activite = Activite::trouverParId($id);

        if ($activite === null) {
            return null;
        }

        return [
            'activite' => $activite,
            'groupes' => Groupe::listerParActivite($id),
        ];
    }
}
