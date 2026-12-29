<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la page "Demandes d'adhésion".
 * Le filtrage par activité et par statut se fait côté client (JavaScript),
 * comme dans la maquette : on transmet simplement la liste complète.
 */
class DemandesAdhesionControleur
{
    public function afficher()
    {
        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'demandes' => DemandeAdhesion::lister(),
            'activites' => Activite::lister(),
        ];
    }
}
