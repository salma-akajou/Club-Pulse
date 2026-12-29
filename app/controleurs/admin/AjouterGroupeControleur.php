<?php

require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class AjouterGroupeControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'id_activite' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $idActivite = (int) ($_POST['id_activite'] ?? 0);

            $valeurs = ['nom' => $nom, 'id_activite' => $idActivite];

            if ($nom === '') {
                $erreurs['nom'] = 'Le nom du groupe est obligatoire.';
            }

            if ($idActivite === 0 || Activite::trouverParId($idActivite) === null) {
                $erreurs['id_activite'] = 'Veuillez sélectionner une activité.';
            }

            if (empty($erreurs)) {
                Groupe::creer($nom, $idActivite);

                header('Location: groupes.php?succes=1');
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
