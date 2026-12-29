<?php

require_once __DIR__ . '/../../modeles/Cotisation.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de "Génération des cotisations du mois" : crée une
 * cotisation pour chaque membre actif d'une activité qui n'en
 * possède pas déjà une pour la période choisie.
 */
class AjouterCotisationControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['id_activite' => '', 'periode' => '', 'date_echeance' => ''];
        $nombreGenerees = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idActivite = (int) ($_POST['id_activite'] ?? 0);
            $periode = trim($_POST['periode'] ?? '');
            $dateEcheance = trim($_POST['date_echeance'] ?? '');

            $valeurs = ['id_activite' => $idActivite, 'periode' => $periode, 'date_echeance' => $dateEcheance];

            $activite = $idActivite !== 0 ? Activite::trouverParId($idActivite) : null;

            if ($activite === null) {
                $erreurs['id_activite'] = 'Veuillez sélectionner une activité.';
            }

            if ($periode === '' || !preg_match('/^\d{4}-\d{2}$/', $periode)) {
                $erreurs['periode'] = 'Veuillez choisir un mois valide.';
            }

            if ($dateEcheance === '') {
                $erreurs['date_echeance'] = 'La date d’échéance est obligatoire.';
            }

            if (empty($erreurs)) {
                $nombreGenerees = Cotisation::genererPourActivite(
                    $idActivite,
                    $periode . '-01',
                    $dateEcheance,
                    (float) $activite['tarif_mensuel']
                );

                header('Location: cotisations.php?succes=' . $nombreGenerees);
                exit;
            }
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'activites' => Activite::lister(),
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ];
    }
}
