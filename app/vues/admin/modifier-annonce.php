<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/ModifierAnnonceControleur.php';

$controleur = new ModifierAnnonceControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: annonces.php');
    exit;
}

$pageActuelle = 'annonces';
$titrePage = 'Modifier une annonce';
$sousTitrePage = 'Mettez à jour le contenu ou la visibilité de l’annonce.';
$utilisateur = $donnees['utilisateur'];
$annonce = $donnees['annonce'];
$erreurs = $donnees['erreurs'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une annonce — Club Pulse</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  >

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  >

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  >

  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="cp-admin-page">

  <?php require __DIR__ . '/../../layouts/admin/sidebar.php'; ?>

  <div class="cp-admin-main">

    <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <main class="cp-announcement-form-page">

      <a href="annonces.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux annonces
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-labelledby="titre-formulaire">

        <div class="cp-admin-form-heading">
          <i class="bi bi-megaphone-fill" aria-hidden="true"></i>
          <h2 id="titre-formulaire">Informations de l’annonce</h2>
        </div>

        <form method="post" enctype="multipart/form-data" novalidate>

          <!-- TITRE -->
          <div class="cp-admin-form-field">
            <label for="titre" class="form-label">Titre</label>

            <input
              type="text"
              id="titre"
              name="titre"
              class="form-control<?= isset($erreurs['titre']) ? ' is-invalid' : '' ?>"
              value="<?= htmlspecialchars($annonce['titre']) ?>"
            >

            <?php if (isset($erreurs['titre'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['titre']) ?></div>
            <?php endif; ?>
          </div>

          <!-- CONTENU -->
          <div class="cp-admin-form-field">
            <label for="contenu" class="form-label">Contenu</label>

            <textarea
              id="contenu"
              name="contenu"
              class="form-control<?= isset($erreurs['contenu']) ? ' is-invalid' : '' ?>"
              rows="5"
            ><?= htmlspecialchars($annonce['contenu']) ?></textarea>

            <?php if (isset($erreurs['contenu'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['contenu']) ?></div>
            <?php endif; ?>
          </div>

          <!-- PHOTO -->
          <div class="cp-admin-form-field">
            <label for="image" class="form-label">Photo</label>

            <img
              src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
              alt=""
              width="150"
              height="95"
              class="mb-2 rounded"
            >

            <input
              type="file"
              id="image"
              name="image"
              class="form-control<?= isset($erreurs['image']) ? ' is-invalid' : '' ?>"
              accept=".jpg,.jpeg,.png,.webp"
              aria-describedby="aide-image"
            >

            <?php if (isset($erreurs['image'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['image']) ?></div>
            <?php endif; ?>

            <p id="aide-image" class="cp-admin-form-hint">
              Laissez vide pour conserver la photo actuelle. Formats acceptés : JPG, PNG ou WebP.
            </p>
          </div>

          <!-- VISIBILITÉ -->
          <div class="cp-admin-form-field">
            <label for="visibilite" class="form-label">Visibilité</label>

            <select id="visibilite" name="visibilite" class="form-select">
              <option value="publique" <?= $annonce['visibilite'] === 'publique' ? 'selected' : '' ?>>Publique</option>
              <option value="membres" <?= $annonce['visibilite'] === 'membres' ? 'selected' : '' ?>>Réservée aux membres</option>
            </select>
          </div>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="annonces.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Enregistrer les modifications</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
