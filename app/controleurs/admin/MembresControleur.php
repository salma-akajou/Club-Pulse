<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Activite.php';

/*
 * Contrôleur de la page "Gestion des membres".
 * Le filtrage par recherche/activité/statut se fait côté client
 * (JavaScript), comme dans la maquette. L'activation/désactivation
 * d'un compte se fait directement depuis cette page.
 */
class MembresControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'basculer_activation') {
            $idMembre = (int) ($_POST['id_utilisateur'] ?? 0);
            Utilisateur::basculerActivation($idMembre);

            $membre = Utilisateur::trouverParId($idMembre);
            $parametre = $membre !== null && $membre['est_actif'] ? 'succes_activation' : 'succes_desactivation';

            header('Location: membres.php?' . $parametre . '=1');
            exit;
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'membres' => Utilisateur::listerMembres(),
            'activites' => Activite::lister(),
        ];
    }
}
