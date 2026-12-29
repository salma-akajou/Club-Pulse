<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur du détail d'une annonce dans l'espace membre.
 * Un membre peut lire une annonce publique ou réservée aux membres.
 */
class DetailAnnonceControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $annonce = $id !== 0 ? Annonce::trouverParId($id) : null;

        if ($annonce === null) {
            return null;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'annonce' => $annonce,
        ];
    }
}
