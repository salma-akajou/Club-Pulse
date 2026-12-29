<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Entrainement.php';
require_once __DIR__ . '/../../modeles/Cotisation.php';
require_once __DIR__ . '/../../modeles/Annonce.php';

/*
 * Contrôleur du tableau de bord de l'espace membre.
 * Résume le groupe du membre, sa prochaine séance, sa prochaine
 * cotisation non payée et les dernières annonces.
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        $utilisateur = Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']);
        $groupe = Groupe::trouverParId((int) $utilisateur['id_groupe']);
        $activite = Activite::trouverParId((int) $groupe['id_activite']);

        $cotisations = Cotisation::listerParMembre($utilisateur['id_utilisateur']);
        $cotisationsNonPayees = array_values(array_filter(
            $cotisations,
            fn ($cotisation) => $cotisation['statut'] === 'non payée'
        ));

        $totalNonPaye = array_sum(array_column($cotisationsNonPayees, 'montant'));

        return [
            'utilisateur' => $utilisateur,
            'groupe' => $groupe,
            'activite' => $activite,
            'prochaineSeance' => Entrainement::prochaineSeancePourGroupe($groupe['id_groupe']),
            'prochainesSeances' => Entrainement::prochainesSeancesPourGroupe($groupe['id_groupe'], 2),
            'nombreCotisationsNonPayees' => count($cotisationsNonPayees),
            'totalNonPaye' => $totalNonPaye,
            'prochaineCotisation' => Cotisation::prochaineNonPayeePourMembre($utilisateur['id_utilisateur']),
            'annonces' => Annonce::listerDernieres(2),
        ];
    }
}
