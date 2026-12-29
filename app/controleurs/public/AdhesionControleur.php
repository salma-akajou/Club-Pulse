<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du formulaire de demande d'adhésion.
 * N'importe qui peut envoyer une demande ; elle ne crée pas
 * automatiquement de compte, c'est l'administrateur qui l'étudie.
 */
class AdhesionControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];
        $activiteChoisie = (int) ($_GET['activite'] ?? $_POST['id_activite'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $idActivite = (int) ($_POST['id_activite'] ?? 0);
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';

            // On garde les valeurs saisies pour réafficher le formulaire
            // en cas d'erreur (sauf les mots de passe, jamais renvoyés).
            $valeurs = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'telephone' => $telephone];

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
            } elseif (Utilisateur::trouverParEmail($email) !== null) {
                $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée par un compte existant.';
            }

            if ($telephone === '') {
                $erreurs['telephone'] = 'Le téléphone est obligatoire.';
            }

            $activite = $idActivite !== 0 ? Activite::trouverParId($idActivite) : null;

            if ($activite === null) {
                $erreurs['id_activite'] = 'Veuillez choisir une activité.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
            } elseif (mb_strlen($motDePasse) < 8) {
                $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }

            if ($confirmation === '') {
                $erreurs['confirmation_mot_de_passe'] = 'Veuillez confirmer le mot de passe.';
            } elseif ($motDePasse !== $confirmation) {
                $erreurs['confirmation_mot_de_passe'] = 'Les deux mots de passe doivent être identiques.';
            }

            if (empty($erreurs)) {
                $idDemande = DemandeAdhesion::creer($nom, $prenom, $email, $telephone, $motDePasse, $idActivite);

                // Permet d'afficher tout de suite le statut de la demande,
                // sans obliger le demandeur à se reconnecter.
                $_SESSION['demande_verifiee_id'] = $idDemande;

                header('Location: statut-demande.php');
                exit;
            }
        }

        return [
            'activites' => Activite::lister(),
            'activiteChoisie' => $activiteChoisie,
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ];
    }
}
