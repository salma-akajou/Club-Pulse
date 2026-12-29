<?php

require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur du détail d'une annonce publique.
 * Une annonce réservée aux membres n'est jamais accessible ici ;
 * l'espace membre a sa propre page de détail pour ces annonces-là.
 */
class DetailAnnonceControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $annonce = Annonce::trouverParId($id);

        if ($annonce === null || $annonce['visibilite'] !== 'publique') {
            return null;
        }

        return [
            'annonce' => $annonce,
        ];
    }
}
