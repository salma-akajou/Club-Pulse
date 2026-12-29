<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la page "Gestion des activités".
 * La suppression n'est possible que si l'activité n'a aucun groupe
 * et n'a jamais reçu de demande d'adhésion (le bouton est désactivé
 * côté vue dans ce cas, vérifié aussi ici).
 */
class ActivitesControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $idActivite = (int) ($_POST['id_activite'] ?? 0);
            $activite = Activite::trouverParId($idActivite);

            if ($activite !== null
                && count(Groupe::listerParActivite($idActivite)) === 0
                && DemandeAdhesion::compterParActivite($idActivite) === 0
            ) {
                Activite::supprimer($idActivite);
                header('Location: activites.php?succes_suppression=1');
                exit;
            }

            header('Location: activites.php');
            exit;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'activites' => Activite::listerAvecNombreGroupes(),
        ];
    }
}
