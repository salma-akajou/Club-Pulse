<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur de la page "Annonces" de l'espace membre.
 * Un membre voit les annonces publiques ET celles réservées aux membres.
 */
class AnnoncesControleur
{
    public function afficher()
    {
        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'annonces' => Annonce::lister(true),
        ];
    }
}
