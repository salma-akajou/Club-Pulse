<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité UTILISATEUR (membres et administrateur).
 */
class Utilisateur
{
    public static function trouverParEmail(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_utilisateur, nom, prenom, email, telephone, mot_de_passe,
                    role, est_actif, date_creation, id_groupe, id_demande
             FROM UTILISATEUR
             WHERE email = ?'
        );
        $stmt->execute([$email]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_utilisateur, nom, prenom, email, telephone, mot_de_passe,
                    role, est_actif, date_creation, id_groupe, id_demande
             FROM UTILISATEUR
             WHERE id_utilisateur = ?'
        );
        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    // Vérifie qu'aucun AUTRE compte n'utilise déjà cette adresse e-mail.
    public static function emailExistePourUnAutreCompte(string $email, int $idUtilisateur)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_utilisateur
             FROM UTILISATEUR
             WHERE email = ? AND id_utilisateur != ?'
        );
        $stmt->execute([$email, $idUtilisateur]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public static function modifierInfos(int $id, string $nom, string $prenom, string $email, string $telephone)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE UTILISATEUR
             SET nom = ?, prenom = ?, email = ?, telephone = ?
             WHERE id_utilisateur = ?'
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
    }

    public static function modifierMotDePasse(int $id, string $nouveauMotDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'UPDATE UTILISATEUR
             SET mot_de_passe = ?
             WHERE id_utilisateur = ?'
        );
        $stmt->execute([$motDePasseHache, $id]);
    }

    public static function compterMembresActifs()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM UTILISATEUR WHERE role = 'membre' AND est_actif = TRUE");

        return (int) $stmt->fetchColumn();
    }

    // Crée le compte membre lorsqu'une demande d'adhésion est acceptée.
    // Le mot de passe est déjà haché (repris tel quel de la demande).
    public static function creerDepuisDemande(
        string $nom,
        string $prenom,
        string $email,
        string $telephone,
        string $motDePasseHache,
        int $idGroupe,
        int $idDemande
    ) {
        global $pdo;

        $stmt = $pdo->prepare(
            "INSERT INTO UTILISATEUR (nom, prenom, email, telephone, mot_de_passe, role, id_groupe, id_demande)
             VALUES (?, ?, ?, ?, ?, 'membre', ?, ?)"
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $motDePasseHache, $idGroupe, $idDemande]);

        return (int) $pdo->lastInsertId();
    }

    // Tous les membres (hors administrateur), avec leur groupe et leur
    // activité, pour la liste de l'espace admin.
    public static function listerMembres()
    {
        global $pdo;

        $stmt = $pdo->query(
            "SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.telephone, u.est_actif,
                    g.id_groupe, g.nom AS groupe_nom, a.id_activite, a.nom AS activite_nom
             FROM UTILISATEUR u
             JOIN GROUPE g ON g.id_groupe = u.id_groupe
             JOIN ACTIVITE a ON a.id_activite = g.id_activite
             WHERE u.role = 'membre'
             ORDER BY u.id_utilisateur DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Modification par l'administrateur : coordonnées ET affectation au groupe.
    public static function modifierInfosEtGroupe(int $id, string $nom, string $prenom, string $email, string $telephone, int $idGroupe)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE UTILISATEUR
             SET nom = ?, prenom = ?, email = ?, telephone = ?, id_groupe = ?
             WHERE id_utilisateur = ?'
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $idGroupe, $id]);
    }

    // Active ou désactive un compte (bascule l'état actuel).
    public static function basculerActivation(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE UTILISATEUR SET est_actif = NOT est_actif WHERE id_utilisateur = ?');
        $stmt->execute([$id]);
    }
}
