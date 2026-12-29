<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité GROUPE.
 * Un groupe appartient à une seule activité.
 */
class Groupe
{
    public static function listerParActivite(int $idActivite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_groupe, nom, id_activite
             FROM GROUPE
             WHERE id_activite = ?
             ORDER BY id_groupe ASC'
        );
        $stmt->execute([$idActivite]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter()
    {
        global $pdo;

        $stmt = $pdo->query('SELECT COUNT(*) FROM GROUPE');

        return (int) $stmt->fetchColumn();
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_groupe, nom, id_activite
             FROM GROUPE
             WHERE id_groupe = ?'
        );
        $stmt->execute([$id]);

        $groupe = $stmt->fetch(PDO::FETCH_ASSOC);

        return $groupe !== false ? $groupe : null;
    }

    // Tous les groupes, avec le nom de leur activité et leur nombre de
    // membres, pour la liste de l'espace admin.
    public static function listerAvecDetails()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT g.id_groupe, g.nom, g.id_activite, a.nom AS activite_nom,
                    (SELECT COUNT(*) FROM UTILISATEUR u WHERE u.id_groupe = g.id_groupe) AS nombre_membres,
                    (SELECT COUNT(*) FROM ENTRAINEMENT e WHERE e.id_groupe = g.id_groupe) AS nombre_entrainements
             FROM GROUPE g
             JOIN ACTIVITE a ON a.id_activite = g.id_activite
             ORDER BY a.nom ASC, g.nom ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Même liste, triée du groupe le plus récemment créé au plus ancien,
    // pour la page "Gestion des groupes" de l'espace admin.
    public static function listerAvecDetailsRecents()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT g.id_groupe, g.nom, g.id_activite, a.nom AS activite_nom,
                    (SELECT COUNT(*) FROM UTILISATEUR u WHERE u.id_groupe = g.id_groupe) AS nombre_membres,
                    (SELECT COUNT(*) FROM ENTRAINEMENT e WHERE e.id_groupe = g.id_groupe) AS nombre_entrainements
             FROM GROUPE g
             JOIN ACTIVITE a ON a.id_activite = g.id_activite
             ORDER BY g.id_groupe DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les membres actuellement affectés à ce groupe (détail d'un groupe).
    public static function listerMembres(int $idGroupe)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_utilisateur, nom, prenom, email, telephone
             FROM UTILISATEUR
             WHERE id_groupe = ?
             ORDER BY id_utilisateur DESC'
        );
        $stmt->execute([$idGroupe]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function creer(string $nom, int $idActivite)
    {
        global $pdo;

        $stmt = $pdo->prepare('INSERT INTO GROUPE (nom, id_activite) VALUES (?, ?)');
        $stmt->execute([$nom, $idActivite]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, string $nom, int $idActivite)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE GROUPE SET nom = ?, id_activite = ? WHERE id_groupe = ?');
        $stmt->execute([$nom, $idActivite, $id]);
    }

    // N'est jamais appelé si le groupe a des membres ou des entraînements
    // (vérifié par le contrôleur avant l'appel).
    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM GROUPE WHERE id_groupe = ?');
        $stmt->execute([$id]);
    }
}
