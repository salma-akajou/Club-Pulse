<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Entrainement.php';
require_once __DIR__ . '/../../modeles/Cotisation.php';

/*
 * Contrôleur du tableau de bord de l'espace administrateur.
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'nombreMembresActifs' => Utilisateur::compterMembresActifs(),
            'nombreGroupes' => Groupe::compter(),
            'nombreActivites' => Activite::compter(),
            'nombreDemandesEnAttente' => DemandeAdhesion::compterEnAttente(),
            'resumeCotisations' => Cotisation::resumeNonPayees(),
            'demandesEnAttente' => DemandeAdhesion::listerEnAttente(3),
            'prochainesSeances' => Entrainement::prochainesSeances(3),
        ];
    }
}
