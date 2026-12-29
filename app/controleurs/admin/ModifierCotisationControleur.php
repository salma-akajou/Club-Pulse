<?php

require_once __DIR__ . '/../../modeles/Cotisation.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class ModifierCotisationControleur
{
    public function afficher()
    {
        $idCotisation = (int) ($_GET['id'] ?? 0);
        $cotisation = $idCotisation !== 0 ? Cotisation::trouverParId($idCotisation) : null;

        if ($cotisation === null) {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $statut = $_POST['statut'] ?? 'non payée';
            $datePaiement = trim($_POST['date_paiement'] ?? '');

            if ($statut === 'payée' && $datePaiement === '') {
                $erreurs['date_paiement'] = 'La date de paiement est obligatoire pour une cotisation payée.';
            }

            if (empty($erreurs)) {
                if ($statut === 'payée') {
                    Cotisation::marquerPayee($idCotisation, $datePaiement);
                } else {
                    Cotisation::marquerNonPayee($idCotisation);
                }

                header('Location: cotisations.php?succes_paiement=1');
                exit;
            }

            $cotisation = array_merge($cotisation, ['statut' => $statut, 'date_paiement' => $datePaiement]);
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'cotisation' => $cotisation,
            'erreurs' => $erreurs,
        ];
    }
}
