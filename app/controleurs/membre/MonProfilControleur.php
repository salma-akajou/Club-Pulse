<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la page "Mon profil".
 * Deux formulaires indépendants sur la même page : les informations
 * personnelles et le mot de passe. Un champ caché "formulaire"
 * permet de savoir lequel a été envoyé.
 */
class MonProfilControleur
{
    public function afficher()
    {
        $idUtilisateur = (int) $_SESSION['utilisateur_id'];

        $erreursInfos = [];
        $erreursMotDePasse = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formulaire = $_POST['formulaire'] ?? '';

            if ($formulaire === 'infos') {
                $erreursInfos = $this->traiterInfos($idUtilisateur);

                if (empty($erreursInfos)) {
                    // Redirection après succès : évite qu'un rafraîchissement
                    // de la page ne renvoie le formulaire, et ramène
                    // directement sur la carte concernée.
                    header('Location: mon-profil.php?succes=infos#titre-informations');
                    exit;
                }
            } elseif ($formulaire === 'mot_de_passe') {
                $erreursMotDePasse = $this->traiterMotDePasse($idUtilisateur);

                if (empty($erreursMotDePasse)) {
                    header('Location: mon-profil.php?succes=mot_de_passe#titre-mot-de-passe');
                    exit;
                }
            }
        }

        $succesInfos = ($_GET['succes'] ?? '') === 'infos';
        $succesMotDePasse = ($_GET['succes'] ?? '') === 'mot_de_passe';

        $utilisateur = Utilisateur::trouverParId($idUtilisateur);
        $groupe = Groupe::trouverParId((int) $utilisateur['id_groupe']);
        $activite = Activite::trouverParId((int) $groupe['id_activite']);

        return [
            'utilisateur' => $utilisateur,
            'groupe' => $groupe,
            'activite' => $activite,
            'erreursInfos' => $erreursInfos,
            'erreursMotDePasse' => $erreursMotDePasse,
            'succesInfos' => $succesInfos,
            'succesMotDePasse' => $succesMotDePasse,
        ];
    }

    private function traiterInfos(int $idUtilisateur)
    {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        $erreurs = [];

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
        } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $idUtilisateur)) {
            $erreurs['email'] = 'Un autre compte utilise déjà cette adresse e-mail.';
        }

        if ($telephone === '') {
            $erreurs['telephone'] = 'Le téléphone est obligatoire.';
        }

        if (empty($erreurs)) {
            Utilisateur::modifierInfos($idUtilisateur, $nom, $prenom, $email, $telephone);

            // Le prénom affiché dans la barre latérale doit être à jour tout de suite.
            $_SESSION['utilisateur_nom'] = $nom;
            $_SESSION['utilisateur_prenom'] = $prenom;
        }

        return $erreurs;
    }

    private function traiterMotDePasse(int $idUtilisateur)
    {
        $motDePasseActuel = $_POST['mot_de_passe_actuel'] ?? '';
        $nouveauMotDePasse = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';

        $utilisateur = Utilisateur::trouverParId($idUtilisateur);

        $erreurs = [];

        if ($motDePasseActuel === '') {
            $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est obligatoire.';
        } elseif (!password_verify($motDePasseActuel, $utilisateur['mot_de_passe'])) {
            $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
        }

        if ($nouveauMotDePasse === '') {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe est obligatoire.';
        } elseif (mb_strlen($nouveauMotDePasse) < 8) {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if ($confirmation === '') {
            $erreurs['confirmation_mot_de_passe'] = 'Veuillez confirmer le nouveau mot de passe.';
        } elseif ($nouveauMotDePasse !== $confirmation) {
            $erreurs['confirmation_mot_de_passe'] = 'Les deux mots de passe doivent être identiques.';
        }

        if (empty($erreurs)) {
            Utilisateur::modifierMotDePasse($idUtilisateur, $nouveauMotDePasse);
        }

        return $erreurs;
    }
}
