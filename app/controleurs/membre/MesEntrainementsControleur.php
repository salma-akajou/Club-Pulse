<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Entrainement.php';

/*
 * Contrôleur de la page "Mes entraînements".
 * Le filtrage par période et par statut se fait côté client (JavaScript),
 * comme dans la maquette : on transmet simplement la liste complète.
 */
class MesEntrainementsControleur
{
    public function afficher()
    {
        $utilisateur = Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']);
        $groupe = Groupe::trouverParId((int) $utilisateur['id_groupe']);

        return [
            'utilisateur' => $utilisateur,
            'groupe' => $groupe,
            'entrainements' => Entrainement::listerParGroupe($groupe['id_groupe']),
        ];
    }
}
