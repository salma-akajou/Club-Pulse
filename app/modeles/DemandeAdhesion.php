<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité DEMANDE_ADHESION.
 * Le demandeur choisit son mot de passe dès l'envoi de sa demande ;
 * il peut ensuite s'en servir pour consulter le statut de sa demande
 * tant qu'elle n'a pas donné lieu à un compte membre.
 */
class DemandeAdhesion
{
    public static function trouverParEmail(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_demande, nom, prenom, email, telephone, mot_de_passe,
                    statut, motif_refus, date_demande, date_traitement, id_activite
             FROM DEMANDE_ADHESION
             WHERE email = ?
             ORDER BY id_demande DESC
             LIMIT 1'
        );
        $stmt->execute([$email]);

        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        return $demande !== false ? $demande : null;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_demande, nom, prenom, email, telephone, mot_de_passe,
                    statut, motif_refus, date_demande, date_traitement, id_activite
             FROM DEMANDE_ADHESION
             WHERE id_demande = ?'
        );
        $stmt->execute([$id]);

        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        return $demande !== false ? $demande : null;
    }

    public static function creer(string $nom, string $prenom, string $email, string $telephone, string $motDePasse, int $idActivite)
    {
        global $pdo;

        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO DEMANDE_ADHESION (nom, prenom, email, telephone, mot_de_passe, id_activite)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $motDePasseHache, $idActivite]);

        return (int) $pdo->lastInsertId();
    }

    // Toutes les demandes, avec le nom de l'activité souhaitée (espace admin).
    public static function lister()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT d.id_demande, d.nom, d.prenom, d.email, d.telephone, d.statut,
                    d.motif_refus, d.date_demande, d.date_traitement, d.id_activite,
                    a.nom AS activite_nom
             FROM DEMANDE_ADHESION d
             JOIN ACTIVITE a ON a.id_activite = d.id_activite
             ORDER BY d.date_demande DESC, d.id_demande DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les demandes en attente les plus récentes, pour le tableau de bord.
    public static function listerEnAttente(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT d.id_demande, d.nom, d.prenom, d.date_demande, a.nom AS activite_nom
             FROM DEMANDE_ADHESION d
             JOIN ACTIVITE a ON a.id_activite = d.id_activite
             WHERE d.statut = 'en attente'
             ORDER BY d.date_demande DESC, d.id_demande DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compterEnAttente()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM DEMANDE_ADHESION WHERE statut = 'en attente'");

        return (int) $stmt->fetchColumn();
    }

    // Nombre de demandes (quel que soit leur statut) qui portent sur une activité.
    public static function compterParActivite(int $idActivite)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM DEMANDE_ADHESION WHERE id_activite = ?');
        $stmt->execute([$idActivite]);

        return (int) $stmt->fetchColumn();
    }

    // Accepte la demande : crée le compte membre et affecte le groupe choisi.
    public static function accepter(int $idDemande, int $idTraitant, int $idGroupe)
    {
        global $pdo;

        $demande = self::trouverParId($idDemande);

        $pdo->beginTransaction();

        require_once __DIR__ . '/Utilisateur.php';
        Utilisateur::creerDepuisDemande(
            $demande['nom'],
            $demande['prenom'],
            $demande['email'],
            $demande['telephone'],
            $demande['mot_de_passe'],
            $idGroupe,
            $idDemande
        );

        $stmt = $pdo->prepare(
            "UPDATE DEMANDE_ADHESION
             SET statut = 'acceptée', id_traitant = ?, date_traitement = NOW()
             WHERE id_demande = ?"
        );
        $stmt->execute([$idTraitant, $idDemande]);

        $pdo->commit();
    }

    public static function refuser(int $idDemande, int $idTraitant, string $motifRefus)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE DEMANDE_ADHESION
             SET statut = 'refusée', id_traitant = ?, date_traitement = NOW(), motif_refus = ?
             WHERE id_demande = ?"
        );
        $stmt->execute([$idTraitant, $motifRefus, $idDemande]);
    }
}
