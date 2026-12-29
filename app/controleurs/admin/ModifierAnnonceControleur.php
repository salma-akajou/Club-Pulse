<?php

require_once __DIR__ . '/../../modeles/Annonce.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class ModifierAnnonceControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function afficher()
    {
        $idAnnonce = (int) ($_GET['id'] ?? 0);
        $annonce = $idAnnonce !== 0 ? Annonce::trouverParId($idAnnonce) : null;

        if ($annonce === null) {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $visibilite = ($_POST['visibilite'] ?? '') === 'membres' ? 'membres' : 'publique';

            if ($titre === '') {
                $erreurs['titre'] = 'Le titre est obligatoire.';
            }

            if ($contenu === '') {
                $erreurs['contenu'] = 'Le contenu est obligatoire.';
            }

            $image = $this->traiterImageEnvoyee($erreurs);

            if (empty($erreurs)) {
                Annonce::modifier($idAnnonce, $titre, $contenu, $image, $visibilite);

                header('Location: annonces.php?succes_modification=1');
                exit;
            }

            $annonce = array_merge($annonce, ['titre' => $titre, 'contenu' => $contenu, 'visibilite' => $visibilite]);
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'annonce' => $annonce,
            'erreurs' => $erreurs,
        ];
    }

    private function traiterImageEnvoyee(array &$erreurs)
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $erreurs['image'] = "Erreur lors de l'envoi de la photo.";
            return null;
        }

        $informations = getimagesize($_FILES['image']['tmp_name']);

        if ($informations === false || !isset(self::TYPES_MIME_AUTORISES[$informations['mime']])) {
            $erreurs['image'] = 'La photo doit être une image JPG, PNG ou WebP.';
            return null;
        }

        $nomFichier = uniqid('annonce_') . '.' . self::TYPES_MIME_AUTORISES[$informations['mime']];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['image']['tmp_name'], $destination);

        return $nomFichier;
    }
}
