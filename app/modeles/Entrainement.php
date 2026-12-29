<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité ENTRAINEMENT.
 * Un membre consulte uniquement les entraînements de son groupe.
 */
class Entrainement
{
    public static function listerParGroupe(int $idGroupe)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_entrainement, date_seance, heure_debut, heure_fin, lieu,
                    nom_entraineur, statut, id_groupe
             FROM ENTRAINEMENT
             WHERE id_groupe = ?
             ORDER BY date_seance DESC, heure_debut DESC'
        );
        $stmt->execute([$idGroupe]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les prochaines séances tous groupes confondus, pour le tableau de bord admin.
    public static function prochainesSeances(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT e.id_entrainement, e.date_seance, e.heure_debut, e.heure_fin, e.lieu,
                    e.nom_entraineur, e.statut, g.nom AS groupe_nom
             FROM ENTRAINEMENT e
             JOIN GROUPE g ON g.id_groupe = e.id_groupe
             WHERE e.statut = 'prévu' AND e.date_seance >= CURDATE()
             ORDER BY e.date_seance ASC, e.heure_debut ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Prochaine séance qui aura réellement lieu (à venir, non annulée).
    public static function prochaineSeancePourGroupe(int $idGroupe)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id_entrainement, date_seance, heure_debut, heure_fin, lieu,
                    nom_entraineur, statut, id_groupe
             FROM ENTRAINEMENT
             WHERE id_groupe = ? AND statut = 'prévu' AND date_seance >= CURDATE()
             ORDER BY date_seance ASC, heure_debut ASC
             LIMIT 1"
        );
        $stmt->execute([$idGroupe]);

        $entrainement = $stmt->fetch(PDO::FETCH_ASSOC);

        return $entrainement !== false ? $entrainement : null;
    }

    // Les prochaines séances à venir du groupe, pour le tableau de bord membre.
    public static function prochainesSeancesPourGroupe(int $idGroupe, int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id_entrainement, date_seance, heure_debut, heure_fin, lieu,
                    nom_entraineur, statut, id_groupe
             FROM ENTRAINEMENT
             WHERE id_groupe = ? AND statut = 'prévu' AND date_seance >= CURDATE()
             ORDER BY date_seance ASC, heure_debut ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $idGroupe, PDO::PARAM_INT);
        $stmt->bindValue(2, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tout le planning, avec le nom du groupe et de l'activité, pour la
    // liste de l'espace admin.
    public static function lister()
    {
        global $pdo;

        $stmt = $pdo->query(
            "SELECT e.id_entrainement, e.date_seance, e.heure_debut, e.heure_fin, e.lieu,
                    e.nom_entraineur, e.statut, e.id_groupe, g.nom AS groupe_nom, a.nom AS activite_nom
             FROM ENTRAINEMENT e
             JOIN GROUPE g ON g.id_groupe = e.id_groupe
             JOIN ACTIVITE a ON a.id_activite = g.id_activite
             ORDER BY e.id_entrainement DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_entrainement, date_seance, heure_debut, heure_fin, lieu,
                    nom_entraineur, statut, id_groupe
             FROM ENTRAINEMENT
             WHERE id_entrainement = ?'
        );
        $stmt->execute([$id]);

        $entrainement = $stmt->fetch(PDO::FETCH_ASSOC);

        return $entrainement !== false ? $entrainement : null;
    }

    // Vrai si une autre séance prévue du même groupe chevauche ce créneau.
    // $idExclu permet d'ignorer la séance en cours de modification.
    public static function chevauche(int $idGroupe, string $dateSeance, string $heureDebut, string $heureFin, ?int $idExclu = null)
    {
        global $pdo;

        $sql = "SELECT COUNT(*)
                FROM ENTRAINEMENT
                WHERE id_groupe = ? AND date_seance = ? AND statut = 'prévu'
                  AND heure_debut < ? AND heure_fin > ?";
        $parametres = [$idGroupe, $dateSeance, $heureFin, $heureDebut];

        if ($idExclu !== null) {
            $sql .= ' AND id_entrainement != ?';
            $parametres[] = $idExclu;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function creer(int $idGroupe, string $dateSeance, string $heureDebut, string $heureFin, string $lieu, string $nomEntraineur, string $statut)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO ENTRAINEMENT (date_seance, heure_debut, heure_fin, lieu, nom_entraineur, statut, id_groupe)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$dateSeance, $heureDebut, $heureFin, $lieu, $nomEntraineur, $statut, $idGroupe]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, int $idGroupe, string $dateSeance, string $heureDebut, string $heureFin, string $lieu, string $nomEntraineur, string $statut)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE ENTRAINEMENT
             SET date_seance = ?, heure_debut = ?, heure_fin = ?, lieu = ?, nom_entraineur = ?, statut = ?, id_groupe = ?
             WHERE id_entrainement = ?'
        );
        $stmt->execute([$dateSeance, $heureDebut, $heureFin, $lieu, $nomEntraineur, $statut, $idGroupe, $id]);
    }
}
