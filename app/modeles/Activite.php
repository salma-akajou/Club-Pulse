<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité ACTIVITE.
 * Une activité comporte plusieurs groupes (ON DELETE RESTRICT).
 */
class Activite
{
    public static function lister()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT id_activite, nom, description, image, tarif_mensuel
             FROM ACTIVITE
             ORDER BY id_activite ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter()
    {
        global $pdo;

        $stmt = $pdo->query('SELECT COUNT(*) FROM ACTIVITE');

        return (int) $stmt->fetchColumn();
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_activite, nom, description, image, tarif_mensuel
             FROM ACTIVITE
             WHERE id_activite = ?'
        );
        $stmt->execute([$id]);

        $activite = $stmt->fetch(PDO::FETCH_ASSOC);

        return $activite !== false ? $activite : null;
    }

    // Toutes les activités avec leur nombre de groupes, pour la liste
    // de l'espace admin (sert aussi au contrôle de suppression).
    public static function listerAvecNombreGroupes()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT a.id_activite, a.nom, a.description, a.image, a.tarif_mensuel,
                    (SELECT COUNT(*) FROM GROUPE g WHERE g.id_activite = a.id_activite) AS nombre_groupes,
                    (SELECT COUNT(*) FROM DEMANDE_ADHESION d WHERE d.id_activite = a.id_activite) AS nombre_demandes
             FROM ACTIVITE a
             ORDER BY a.id_activite DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function creer(string $nom, string $description, float $tarifMensuel, string $image)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO ACTIVITE (nom, description, image, tarif_mensuel)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $description, $image, $tarifMensuel]);

        return (int) $pdo->lastInsertId();
    }

    // $image reste inchangée si aucune nouvelle photo n'a été envoyée (null).
    public static function modifier(int $id, string $nom, string $description, float $tarifMensuel, ?string $image)
    {
        global $pdo;

        if ($image === null) {
            $stmt = $pdo->prepare(
                'UPDATE ACTIVITE SET nom = ?, description = ?, tarif_mensuel = ? WHERE id_activite = ?'
            );
            $stmt->execute([$nom, $description, $tarifMensuel, $id]);

            return;
        }

        $stmt = $pdo->prepare(
            'UPDATE ACTIVITE SET nom = ?, description = ?, tarif_mensuel = ?, image = ? WHERE id_activite = ?'
        );
        $stmt->execute([$nom, $description, $tarifMensuel, $image, $id]);
    }

    // N'est jamais appelé si l'activité a des groupes (vérifié par le contrôleur).
    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM ACTIVITE WHERE id_activite = ?');
        $stmt->execute([$id]);
    }
}
