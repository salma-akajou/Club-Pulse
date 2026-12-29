<?php

require_once __DIR__ . '/../../modeles/Activite.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

class ModifierActiviteControleur
{
    private const TYPES_MIME_AUTORISES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function afficher()
    {
        $idActivite = (int) ($_GET['id'] ?? 0);
        $activite = $idActivite !== 0 ? Activite::trouverParId($idActivite) : null;

        if ($activite === null) {
            return null;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $tarifMensuel = trim($_POST['tarif_mensuel'] ?? '');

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

            if (empty($erreurs)) {
                Activite::modifier($idActivite, $nom, $description, (float) $tarifMensuel, $image);

                header('Location: activites.php?succes_modification=1');
                exit;
            }

            $activite = array_merge($activite, [
                'nom' => $nom, 'description' => $description, 'tarif_mensuel' => $tarifMensuel,
            ]);
        }

        return [
            'utilisateur' => Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']),
            'activite' => $activite,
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

        $nomFichier = uniqid('activite_') . '.' . self::TYPES_MIME_AUTORISES[$informations['mime']];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['image']['tmp_name'], $destination);

        return $nomFichier;
    }
}
