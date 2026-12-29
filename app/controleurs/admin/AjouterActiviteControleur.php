<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class AjouterActiviteControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'description' => '', 'tarif_mensuel' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $tarifMensuel = trim($_POST['tarif_mensuel'] ?? '');

            $valeurs = ['nom' => $nom, 'description' => $description, 'tarif_mensuel' => $tarifMensuel];

            if ($nom === '') {
                $erreurs['nom'] = 'Le nom de l’activité est obligatoire.';
            }

            if ($description === '') {
                $erreurs['description'] = 'La description est obligatoire.';
            }

            if ($tarifMensuel === '' || !is_numeric($tarifMensuel) || (float) $tarifMensuel <= 0) {
                $erreurs['tarif_mensuel'] = 'Le tarif mensuel doit être un nombre strictement positif.';
            }

            $image = $this->traiterImageEnvoyee($erreurs);

            if ($image === null && !isset($erreurs['image'])) {
                $erreurs['image'] = 'La photo de l’activité est obligatoire.';
            }

            if (empty($erreurs)) {
                Activite::creer($nom, $description, (float) $tarifMensuel, $image);

                header('Location: activites.php?succes=1');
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

        $nomFichier = uniqid('activite_') . '.' . self::TYPES_MIME_AUTORISES[$informations['mime']];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['image']['tmp_name'], $destination);

        return $nomFichier;
    }
}
