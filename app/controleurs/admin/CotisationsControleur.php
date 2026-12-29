<?php

require_once __DIR__ . '/../../modeles/Cotisation.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class CotisationsControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            Cotisation::supprimer((int) ($_POST['id_cotisation'] ?? 0));

            header('Location: cotisations.php?succes_suppression=1');
            exit;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'cotisations' => Cotisation::lister(),
            'groupes' => Groupe::listerAvecDetails(),
        ];
    }
}
