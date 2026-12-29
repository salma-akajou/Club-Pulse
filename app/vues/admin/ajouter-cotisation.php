<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/AjouterCotisationControleur.php';

$controleur = new AjouterCotisationControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'cotisations';
$titrePage = 'Générer les cotisations du mois';
$sousTitrePage = 'Choisissez une activité, un mois et une échéance pour créer les cotisations des membres actifs concernés.';
$utilisateur = $donnees['utilisateur'];
$erreurs = $donnees['erreurs'];
$valeurs = $donnees['valeurs'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Générer les cotisations — Club Pulse</title>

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

    <main class="cp-payment-form-page">

      <a href="cotisations.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux cotisations
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-labelledby="titre-formulaire">

        <div class="cp-admin-form-heading">
          <i class="bi bi-wallet2" aria-hidden="true"></i>
          <h2 id="titre-formulaire">Informations de la génération</h2>
        </div>

        <form method="post" novalidate>

          <!-- ACTIVITÉ -->
          <div class="cp-admin-form-field">
            <label for="activite" class="form-label">Activité</label>

            <select
              id="activite"
              name="id_activite"
              class="form-select<?= isset($erreurs['id_activite']) ? ' is-invalid' : '' ?>"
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
          </div>

          <div class="row">

            <!-- MOIS -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="periode" class="form-label">Mois</label>

                <input
                  type="month"
                  id="periode"
                  name="periode"
                  class="form-control<?= isset($erreurs['periode']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($valeurs['periode']) ?>"
                >

                <?php if (isset($erreurs['periode'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['periode']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- ÉCHÉANCE -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="date_echeance" class="form-label">Date d’échéance</label>

                <input
                  type="date"
                  id="date_echeance"
                  name="date_echeance"
                  class="form-control<?= isset($erreurs['date_echeance']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($valeurs['date_echeance']) ?>"
                >

                <?php if (isset($erreurs['date_echeance'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['date_echeance']) ?></div>
                <?php endif; ?>
              </div>
            </div>

          </div>

          <p class="cp-admin-form-hint">
            Une cotisation sera créée pour chaque membre actif d’un groupe de cette activité qui n’en possède pas déjà une pour le mois choisi, avec pour montant le tarif mensuel de l’activité.
          </p>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="cotisations.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Générer les cotisations</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
