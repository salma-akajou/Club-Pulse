<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Cotisation.php';

/*
 * Contrôleur de la page "Mes cotisations".
 * Le filtrage par statut se fait côté client (JavaScript), comme dans
 * la maquette : on transmet simplement la liste complète.
 */
class MesCotisationsControleur
{
    public function afficher()
    {
        $utilisateur = Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']);
        $cotisations = Cotisation::listerParMembre($utilisateur['id_utilisateur']);

        $totalMontant = 0;
        $totalPaye = 0;

        foreach ($cotisations as $cotisation) {
            $totalMontant += (float) $cotisation['montant'];

            if ($cotisation['statut'] === 'payée') {
                $totalPaye += (float) $cotisation['montant'];
            }
        }

        return [
            'utilisateur' => $utilisateur,
            'cotisations' => $cotisations,
            'totalMontant' => $totalMontant,
            'totalPaye' => $totalPaye,
            'resteAPayer' => $totalMontant - $totalPaye,
        ];
    }
}
