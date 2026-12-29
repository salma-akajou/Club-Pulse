<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/AjouterGroupeControleur.php';

$controleur = new AjouterGroupeControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'groupes';
$titrePage = 'Ajouter un groupe';
$sousTitrePage = 'Créez un nouveau groupe pour une activité.';
$utilisateur = $donnees['utilisateur'];
$erreurs = $donnees['erreurs'];
$valeurs = $donnees['valeurs'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter un groupe — Club Pulse</title>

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

    <main class="cp-admin-group-form-page">

      <a href="groupes.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux groupes
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-labelledby="titre-formulaire">

        <div class="cp-admin-form-heading">
          <i class="bi bi-people" aria-hidden="true"></i>
          <h2 id="titre-formulaire">Informations du groupe</h2>
        </div>

        <form method="post" novalidate>

          <!-- NOM -->
          <div class="cp-admin-form-field">
            <label for="nom" class="form-label">Nom du groupe</label>

            <input
              type="text"
              id="nom"
              name="nom"
              class="form-control<?= isset($erreurs['nom']) ? ' is-invalid' : '' ?>"
              placeholder="Ex. : Fitness — Groupe 3"
              value="<?= htmlspecialchars($valeurs['nom']) ?>"
            >

            <?php if (isset($erreurs['nom'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['nom']) ?></div>
            <?php endif; ?>
          </div>

          <!-- ACTIVITÉ -->
          <div class="cp-admin-form-field">
            <label for="activite" class="form-label">Activité associée</label>

            <select
              id="activite"
              name="id_activite"
              class="form-select<?= isset($erreurs['id_activite']) ? ' is-invalid' : '' ?>"
              aria-describedby="aide-activite"
            >
              <option value="" <?= $valeurs['id_activite'] === '' ? 'selected' : '' ?> disabled>Sélectionnez une activité</option>

              <?php foreach ($donnees['activites'] as $activite): ?>
                <option value="<?= (int) $activite['id_activite'] ?>" <?= (int) $valeurs['id_activite'] === (int) $activite['id_activite'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($activite['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <?php if (isset($erreurs['id_activite'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['id_activite']) ?></div>
            <?php endif; ?>

            <p id="aide-activite" class="cp-admin-form-hint">Chaque groupe est associé à une seule activité.</p>
          </div>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="groupes.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Ajouter le groupe</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
