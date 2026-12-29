<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité COTISATION.
 * Un membre consulte uniquement ses propres cotisations.
 */
class Cotisation
{
    public static function listerParMembre(int $idMembre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_cotisation, periode, montant, date_echeance, statut, date_paiement, id_membre
             FROM COTISATION
             WHERE id_membre = ?
             ORDER BY periode DESC'
        );
        $stmt->execute([$idMembre]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Nombre et montant total des cotisations non payées, pour le tableau de bord admin.
    public static function resumeNonPayees()
    {
        global $pdo;

        $stmt = $pdo->query(
            "SELECT COUNT(*) AS nombre, COALESCE(SUM(montant), 0) AS total
             FROM COTISATION
             WHERE statut = 'non payée'"
        );

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // La prochaine cotisation non payée, pour le tableau de bord.
    public static function prochaineNonPayeePourMembre(int $idMembre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id_cotisation, periode, montant, date_echeance, statut, date_paiement, id_membre
             FROM COTISATION
             WHERE id_membre = ? AND statut = 'non payée'
             ORDER BY date_echeance ASC
             LIMIT 1"
        );
        $stmt->execute([$idMembre]);

        $cotisation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cotisation !== false ? $cotisation : null;
    }

    // Toutes les cotisations, avec le membre et son groupe, pour la liste de l'espace admin.
    public static function lister()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT c.id_cotisation, c.periode, c.montant, c.date_echeance, c.statut, c.date_paiement, c.id_membre,
                    u.nom, u.prenom, g.id_groupe, g.nom AS groupe_nom
             FROM COTISATION c
             JOIN UTILISATEUR u ON u.id_utilisateur = c.id_membre
             JOIN GROUPE g ON g.id_groupe = u.id_groupe
             ORDER BY c.id_cotisation DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT c.id_cotisation, c.periode, c.montant, c.date_echeance, c.statut, c.date_paiement, c.id_membre,
                    u.nom, u.prenom
             FROM COTISATION c
             JOIN UTILISATEUR u ON u.id_utilisateur = c.id_membre
             WHERE c.id_cotisation = ?'
        );
        $stmt->execute([$id]);

        $cotisation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cotisation !== false ? $cotisation : null;
    }

    // Crée une cotisation pour chaque membre actif d'un groupe de cette
    // activité qui n'en possède pas déjà une pour la période donnée.
    // Retourne le nombre de cotisations créées.
    public static function genererPourActivite(int $idActivite, string $periode, string $dateEcheance, float $montant)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT u.id_utilisateur
             FROM UTILISATEUR u
             JOIN GROUPE g ON g.id_groupe = u.id_groupe
             WHERE g.id_activite = ? AND u.role = 'membre' AND u.est_actif = TRUE
               AND NOT EXISTS (
                   SELECT 1 FROM COTISATION c WHERE c.id_membre = u.id_utilisateur AND c.periode = ?
               )"
        );
        $stmt->execute([$idActivite, $periode]);
        $membres = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $insertion = $pdo->prepare(
            "INSERT INTO COTISATION (periode, montant, date_echeance, statut, id_membre)
             VALUES (?, ?, ?, 'non payée', ?)"
        );

        foreach ($membres as $idMembre) {
            $insertion->execute([$periode, $montant, $dateEcheance, $idMembre]);
        }

        return count($membres);
    }

    public static function marquerPayee(int $id, string $datePaiement)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE COTISATION SET statut = 'payée', date_paiement = ? WHERE id_cotisation = ?"
        );
        $stmt->execute([$datePaiement, $id]);
    }

    public static function marquerNonPayee(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE COTISATION SET statut = 'non payée', date_paiement = NULL WHERE id_cotisation = ?"
        );
        $stmt->execute([$id]);
    }

    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM COTISATION WHERE id_cotisation = ?');
        $stmt->execute([$id]);
    }
}
