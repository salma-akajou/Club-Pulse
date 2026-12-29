<?php

require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class ModifierGroupeControleur
{
    public function afficher()
    {
        $idGroupe = (int) ($_GET['id'] ?? 0);
        $groupe = $idGroupe !== 0 ? Groupe::trouverParId($idGroupe) : null;

        if ($groupe === null) {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $idActivite = (int) ($_POST['id_activite'] ?? 0);

            if ($nom === '') {
                $erreurs['nom'] = 'Le nom du groupe est obligatoire.';
            }

            if ($idActivite === 0 || Activite::trouverParId($idActivite) === null) {
                $erreurs['id_activite'] = 'Veuillez sélectionner une activité.';
            }

            if (empty($erreurs)) {
                Groupe::modifier($idGroupe, $nom, $idActivite);

                header('Location: groupes.php?succes_modification=1');
                exit;
            }

            $groupe = array_merge($groupe, ['nom' => $nom, 'id_activite' => $idActivite]);
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'groupe' => $groupe,
            'activites' => Activite::lister(),
            'erreurs' => $erreurs,
        ];
    }
}
