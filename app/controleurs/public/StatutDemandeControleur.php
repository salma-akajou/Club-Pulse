<?php

require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de consultation du statut d'une demande d'adhésion,
 * réservé au demandeur authentifié via ConnexionControleur
 * (voir $_SESSION['demande_verifiee_id']).
 */
class StatutDemandeControleur
{
    public function afficher()
    {
        $id = (int) ($_SESSION['demande_verifiee_id'] ?? 0);

        if ($id === 0) {
            return null;
        }

        $demande = DemandeAdhesion::trouverParId($id);

        if ($demande === null) {
            return null;
        }

        return [
            'demande' => $demande,
            'activite' => Activite::trouverParId((int) $demande['id_activite']),
        ];
    }
}
