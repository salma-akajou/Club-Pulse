<?php

require_once __DIR__ . '/../../modeles/Entrainement.php';
require_once __DIR__ . '/../../modeles/Groupe.php';
require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class AjouterEntrainementControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = [
            'id_groupe' => '', 'date_seance' => '', 'lieu' => '',
            'heure_debut' => '', 'heure_fin' => '', 'nom_entraineur' => '', 'statut' => 'prévu',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idGroupe = (int) ($_POST['id_groupe'] ?? 0);
            $dateSeance = trim($_POST['date_seance'] ?? '');
            $lieu = trim($_POST['lieu'] ?? '');
            $heureDebut = trim($_POST['heure_debut'] ?? '');
            $heureFin = trim($_POST['heure_fin'] ?? '');
            $nomEntraineur = trim($_POST['nom_entraineur'] ?? '');
            $statut = $_POST['statut'] ?? 'prévu';

            $valeurs = [
                'id_groupe' => $idGroupe, 'date_seance' => $dateSeance, 'lieu' => $lieu,
                'heure_debut' => $heureDebut, 'heure_fin' => $heureFin,
                'nom_entraineur' => $nomEntraineur, 'statut' => $statut,
            ];

            if ($idGroupe === 0 || Groupe::trouverParId($idGroupe) === null) {
                $erreurs['id_groupe'] = 'Veuillez sélectionner un groupe.';
            }

            if ($dateSeance === '') {
                $erreurs['date_seance'] = 'La date est obligatoire.';
            }

            if ($lieu === '') {
                $erreurs['lieu'] = 'Le lieu est obligatoire.';
            }

            if ($heureDebut === '') {
                $erreurs['heure_debut'] = 'L’heure de début est obligatoire.';
            }

            if ($heureFin === '') {
                $erreurs['heure_fin'] = 'L’heure de fin est obligatoire.';
            } elseif ($heureDebut !== '' && $heureFin <= $heureDebut) {
                $erreurs['heure_fin'] = 'L’heure de fin doit être postérieure à l’heure de début.';
            }

            if ($nomEntraineur === '') {
                $erreurs['nom_entraineur'] = 'Le nom de l’entraîneur est obligatoire.';
            }

            if (empty($erreurs) && Entrainement::chevauche($idGroupe, $dateSeance, $heureDebut, $heureFin)) {
                $erreurs['heure_fin'] = 'Ce groupe a déjà une séance prévue sur ce créneau.';
            }

            if (empty($erreurs)) {
                Entrainement::creer($idGroupe, $dateSeance, $heureDebut, $heureFin, $lieu, $nomEntraineur, $statut);

                header('Location: entrainements.php?succes=1');
                exit;
            }
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'activites' => Activite::lister(),
            'groupes' => Groupe::listerAvecDetails(),
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ];
    }
}
