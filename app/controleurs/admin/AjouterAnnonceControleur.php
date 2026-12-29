<?php

require_once __DIR__ . '/../../modeles/Annonce.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class AjouterAnnonceControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['titre' => '', 'contenu' => '', 'visibilite' => 'publique'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $visibilite = ($_POST['visibilite'] ?? '') === 'membres' ? 'membres' : 'publique';

            $valeurs = ['titre' => $titre, 'contenu' => $contenu, 'visibilite' => $visibilite];

            if ($titre === '') {
                $erreurs['titre'] = 'Le titre est obligatoire.';
            }

            if ($contenu === '') {
                $erreurs['contenu'] = 'Le contenu est obligatoire.';
            }

            $image = $this->traiterImageEnvoyee($erreurs);

            if ($image === null && !isset($erreurs['image'])) {
                $erreurs['image'] = 'La photo est obligatoire.';
            }

            if (empty($erreurs)) {
                Annonce::creer($titre, $contenu, $image, $visibilite);

                header('Location: annonces.php?succes=1');
                exit;
            }
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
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
