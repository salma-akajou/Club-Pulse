<?php

require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la page "Gestion des groupes".
 * La suppression n'est possible que si le groupe n'a ni membre
 * ni entraînement (le bouton est désactivé côté vue sinon).
 */
class GroupesControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $idGroupe = (int) ($_POST['id_groupe'] ?? 0);

            foreach (Groupe::listerAvecDetails() as $groupe) {
                if ((int) $groupe['id_groupe'] === $idGroupe
                    && (int) $groupe['nombre_membres'] === 0
                    && (int) $groupe['nombre_entrainements'] === 0
                ) {
                    Groupe::supprimer($idGroupe);
                    header('Location: groupes.php?succes_suppression=1');
                    exit;
                }
            }

            header('Location: groupes.php');
            exit;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'groupes' => Groupe::listerAvecDetailsRecents(),
            'activites' => Activite::lister(),
        ];
    }
}
