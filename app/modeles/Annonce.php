<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité ANNONCE.
 * Les annonces de visibilité "membres" ne sont accessibles
 * qu'aux utilisateurs connectés (membre ou administrateur).
 */
class Annonce
{
    // Annonces publiques, ou toutes les annonces si un utilisateur est connecté.
    public static function lister(bool $utilisateurConnecte)
    {
        global $pdo;

        $sql = 'SELECT id_annonce, titre, contenu, image, date_publication, visibilite
                FROM ANNONCE';

        if (!$utilisateurConnecte) {
            $sql .= " WHERE visibilite = 'publique'";
        }

        $sql .= ' ORDER BY date_publication DESC, id_annonce DESC';

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les plus récentes, pour l'aperçu de la page d'accueil.
    public static function listerDernieresPubliques(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id_annonce, titre, contenu, image, date_publication, visibilite
             FROM ANNONCE
             WHERE visibilite = 'publique'
             ORDER BY date_publication DESC, id_annonce DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les plus récentes, toutes visibilités confondues (espace membre).
    public static function listerDernieres(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_annonce, titre, contenu, image, date_publication, visibilite
             FROM ANNONCE
             ORDER BY date_publication DESC, id_annonce DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id_annonce, titre, contenu, image, date_publication, visibilite
             FROM ANNONCE
             WHERE id_annonce = ?'
        );
        $stmt->execute([$id]);

        $annonce = $stmt->fetch(PDO::FETCH_ASSOC);

        return $annonce !== false ? $annonce : null;
    }

    public static function creer(string $titre, string $contenu, string $image, string $visibilite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO ANNONCE (titre, contenu, image, visibilite) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$titre, $contenu, $image, $visibilite]);

        return (int) $pdo->lastInsertId();
    }

    // $image reste inchangée si aucune nouvelle photo n'a été envoyée (null).
    public static function modifier(int $id, string $titre, string $contenu, ?string $image, string $visibilite)
    {
        global $pdo;

        if ($image === null) {
            $stmt = $pdo->prepare(
                'UPDATE ANNONCE SET titre = ?, contenu = ?, visibilite = ? WHERE id_annonce = ?'
            );
            $stmt->execute([$titre, $contenu, $visibilite, $id]);

            return;
        }

        $stmt = $pdo->prepare(
            'UPDATE ANNONCE SET titre = ?, contenu = ?, image = ?, visibilite = ? WHERE id_annonce = ?'
        );
        $stmt->execute([$titre, $contenu, $image, $visibilite, $id]);
    }

    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM ANNONCE WHERE id_annonce = ?');
        $stmt->execute([$id]);
    }
}
