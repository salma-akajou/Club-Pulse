<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/DemandeAdhesion.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Groupe.php';

/*
 * Contrôleur du détail d'une demande d'adhésion.
 * Deux formulaires indépendants, visibles uniquement tant que la
 * demande est en attente : acceptation (avec choix du groupe) ou refus
 * (avec motif).
 */
class DetailDemandeControleur
{
    public function afficher()
    {
        $idDemande = (int) ($_GET['id'] ?? 0);
        $demande = $idDemande !== 0 ? DemandeAdhesion::trouverParId($idDemande) : null;

        if ($demande === null) {
            return null;
        }

        $erreursAcceptation = [];
        $erreursRefus = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $demande['statut'] === 'en attente') {
            $action = $_POST['action'] ?? '';
            $idAdmin = (int) $_SESSION['utilisateur_id'];

            if ($action === 'accepter') {
                $idGroupe = (int) ($_POST['id_groupe'] ?? 0);
                $groupe = $idGroupe !== 0 ? Groupe::trouverParId($idGroupe) : null;

                if ($groupe === null || $groupe['id_activite'] !== $demande['id_activite']) {
                    $erreursAcceptation['id_groupe'] = 'Veuillez sélectionner un groupe de l’activité demandée.';
                }

                if (empty($erreursAcceptation)) {
                    DemandeAdhesion::accepter($idDemande, $idAdmin, $idGroupe);

                    header('Location: detail-demande.php?id=' . $idDemande);
                    exit;
                }
            } elseif ($action === 'refuser') {
                $motifRefus = trim($_POST['motif_refus'] ?? '');

                if ($motifRefus === '') {
                    $erreursRefus['motif_refus'] = 'Le motif de refus est obligatoire.';
                }

                if (empty($erreursRefus)) {
                    DemandeAdhesion::refuser($idDemande, $idAdmin, $motifRefus);

                    header('Location: detail-demande.php?id=' . $idDemande);
                    exit;
                }
            }

            // On recharge la demande : son statut a pu changer.
            $demande = DemandeAdhesion::trouverParId($idDemande);
        }

        // Si la demande a été acceptée, on retrouve le groupe affecté au
        // compte membre créé, pour l'afficher dans le résumé de la décision.
        $groupeAffecte = null;

        if ($demande['statut'] === 'acceptée') {
            $membre = Utilisateur::trouverParEmail($demande['email']);

            if ($membre !== null && $membre['id_groupe'] !== null) {
                $groupe = Groupe::trouverParId((int) $membre['id_groupe']);
                $groupeAffecte = $groupe !== null ? $groupe['nom'] : null;
            }
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'demande' => $demande,
            'activite' => Activite::trouverParId($demande['id_activite']),
            'groupes' => Groupe::listerParActivite($demande['id_activite']),
            'groupeAffecte' => $groupeAffecte,
            'erreursAcceptation' => $erreursAcceptation,
            'erreursRefus' => $erreursRefus,
        ];
    }
}
