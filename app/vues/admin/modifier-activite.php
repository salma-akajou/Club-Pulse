<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/ModifierActiviteControleur.php';

$controleur = new ModifierActiviteControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: activites.php');
    exit;
}

$pageActuelle = 'activites';
$titrePage = 'Modifier une activité';
$sousTitrePage = 'Mettez à jour les informations de l’activité.';
$utilisateur = $donnees['utilisateur'];
$activite = $donnees['activite'];
$erreurs = $donnees['erreurs'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une activité — Club Pulse</title>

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

    <main class="cp-admin-activity-form-page">

      <a href="activites.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux activités
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-labelledby="titre-formulaire">

        <div class="cp-admin-form-heading">
          <i class="bi bi-grid-fill" aria-hidden="true"></i>
          <h2 id="titre-formulaire">Informations de l’activité</h2>
        </div>

        <form method="post" enctype="multipart/form-data" novalidate>

          <!-- NOM -->
          <div class="cp-admin-form-field">
            <label for="nom" class="form-label">Nom de l’activité</label>

            <input
              type="text"
              id="nom"
              name="nom"
              class="form-control<?= isset($erreurs['nom']) ? ' is-invalid' : '' ?>"
              value="<?= htmlspecialchars($activite['nom']) ?>"
            >

            <?php if (isset($erreurs['nom'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['nom']) ?></div>
            <?php endif; ?>
          </div>

          <!-- DESCRIPTION -->
          <div class="cp-admin-form-field">
            <label for="description" class="form-label">Description</label>

            <textarea
              id="description"
              name="description"
              class="form-control<?= isset($erreurs['description']) ? ' is-invalid' : '' ?>"
              rows="5"
            ><?= htmlspecialchars($activite['description']) ?></textarea>

            <?php if (isset($erreurs['description'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['description']) ?></div>
            <?php endif; ?>
          </div>

          <!-- TARIF MENSUEL -->
          <div class="cp-admin-form-field">
            <label for="tarif_mensuel" class="form-label">Tarif mensuel (€)</label>

            <input
              type="number"
              id="tarif_mensuel"
              name="tarif_mensuel"
              class="form-control<?= isset($erreurs['tarif_mensuel']) ? ' is-invalid' : '' ?>"
              min="0.01"
              step="0.01"
              value="<?= htmlspecialchars($activite['tarif_mensuel']) ?>"
              aria-describedby="aide-tarif"
            >

            <?php if (isset($erreurs['tarif_mensuel'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['tarif_mensuel']) ?></div>
            <?php endif; ?>

            <p id="aide-tarif" class="cp-admin-form-hint">
              Montant mensuel utilisé pour générer les cotisations des membres de cette activité.
            </p>
          </div>

          <!-- PHOTO -->
          <div class="cp-admin-form-field">
            <label for="image" class="form-label">Photo de l’activité</label>

            <img
              src="../../assets/images/<?= htmlspecialchars($activite['image']) ?>"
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

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="activites.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Enregistrer les modifications</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
