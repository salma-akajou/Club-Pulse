<?php

require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur de la liste des annonces publiques.
 * Les annonces réservées aux membres ont leur propre page
 * dans l'espace membre.
 */
class AnnoncesControleur
{
    public function afficher()
    {
        return [
            'annonces' => Annonce::lister(false),
        ];
    }
}
