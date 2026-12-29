<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';

/*
 * Contrôleur de la connexion.
 * Un compte (membre ou administrateur) est prioritaire sur une simple
 * demande d'adhésion : un demandeur accepté a toujours un compte créé
 * avec la même adresse e-mail, donc cette première vérification suffit
 * à le faire arriver directement dans son espace membre.
 * Si aucun compte ne correspond, on vérifie s'il s'agit d'un demandeur
 * qui souhaite seulement consulter le statut de sa demande (en attente
 * ou refusée : une demande acceptée a toujours donné lieu à un compte).
 */
class ConnexionControleur
{
    public function afficher()
    {
        $erreurs = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            if ($email === '') {
                $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
            }

            if (empty($erreurs)) {
                $utilisateur = Utilisateur::trouverParEmail($email);

                if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                    if (!$utilisateur['est_actif']) {
                        $erreurs['general'] = 'Ce compte a été désactivé.';
                    } else {
                        $_SESSION['utilisateur_id'] = $utilisateur['id_utilisateur'];
                        $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
                        $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
                        $_SESSION['utilisateur_role'] = $utilisateur['role'];

                        // Nouvel identifiant de session après la connexion
                        // (empêche la réutilisation d'un ancien identifiant).
                        session_regenerate_id(true);

                        if ($utilisateur['role'] === 'administrateur') {
                            header('Location: ../admin/tableau-de-bord.php');
                        } else {
                            header('Location: ../membre/tableau-de-bord.php');
                        }

                        exit;
                    }
                } else {
                    $demande = DemandeAdhesion::trouverParEmail($email);

                    if ($demande !== null && password_verify($motDePasse, $demande['mot_de_passe'])) {
                        // Pas de vrai compte : on garde seulement l'identifiant de la
                        // demande en session, pour que statut-demande.php puisse
                        // vérifier qu'il s'agit bien du demandeur authentifié
                        // (et non d'un identifiant deviné dans l'URL).
                        $_SESSION['demande_verifiee_id'] = $demande['id_demande'];

                        header('Location: statut-demande.php');
                        exit;
                    }

                    $erreurs['general'] = 'Adresse e-mail ou mot de passe incorrect.';
                }
            }
        }

        return [
            'erreurs' => $erreurs,
            'email' => $email,
        ];
    }
}
