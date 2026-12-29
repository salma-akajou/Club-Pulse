<?php

require_once __DIR__ . '/../../modeles/Annonce.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class AnnoncesControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            Annonce::supprimer((int) ($_POST['id_annonce'] ?? 0));

            header('Location: annonces.php?succes_suppression=1');
            exit;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'annonces' => Annonce::lister(true),
        ];
    }
}
