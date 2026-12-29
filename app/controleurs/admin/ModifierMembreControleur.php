<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la page "Modifier un membre".
 * Le groupe proposé est limité à l'activité d'origine du membre
 * (règle de gestion : le groupe affecté doit correspondre à
 * l'activité retenue pour son adhésion).
 */
class ModifierMembreControleur
{
    public function afficher()
    {
        $idMembre = (int) ($_GET['id'] ?? 0);
        $membre = $idMembre !== 0 ? Utilisateur::trouverParId($idMembre) : null;

        if ($membre === null || $membre['role'] !== 'membre') {
            return null;
        }

        $groupeActuel = Groupe::trouverParId((int) $membre['id_groupe']);
        $activite = Activite::trouverParId((int) $groupeActuel['id_activite']);

        $erreurs = [];
        $succes = ($_GET['succes_modification'] ?? '') === '1';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $idGroupe = (int) ($_POST['id_groupe'] ?? 0);

            if ($nom === '') {
                $erreurs['nom'] = 'Le nom est obligatoire.';
            }

            if ($prenom === '') {
                $erreurs['prenom'] = 'Le prénom est obligatoire.';
            }

            if ($email === '') {
                $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs['email'] = 'L’adresse e-mail n’est pas valide.';
            } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $idMembre)) {
                $erreurs['email'] = 'Un autre compte utilise déjà cette adresse e-mail.';
            }

            if ($telephone === '') {
                $erreurs['telephone'] = 'Le téléphone est obligatoire.';
            }

            $groupeChoisi = $idGroupe !== 0 ? Groupe::trouverParId($idGroupe) : null;

            if ($groupeChoisi === null || $groupeChoisi['id_activite'] !== $activite['id_activite']) {
                $erreurs['id_groupe'] = 'Veuillez sélectionner un groupe de l’activité ' . $activite['nom'] . '.';
            }

            if (empty($erreurs)) {
                Utilisateur::modifierInfosEtGroupe($idMembre, $nom, $prenom, $email, $telephone, $idGroupe);

                header('Location: modifier-membre.php?id=' . $idMembre . '&succes_modification=1');
                exit;
            }

            // On réaffiche les valeurs saisies (hors groupe, déjà dans $_POST).
            $membre = array_merge($membre, [
                'nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'telephone' => $telephone,
            ]);
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'membre' => $membre,
            'activite' => $activite,
            'groupes' => Groupe::listerParActivite($activite['id_activite']),
            'erreurs' => $erreurs,
            'succes' => $succes,
        ];
    }
}
