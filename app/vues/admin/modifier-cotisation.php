<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/ModifierCotisationControleur.php';

$controleur = new ModifierCotisationControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: cotisations.php');
    exit;
}

$pageActuelle = 'cotisations';
$titrePage = 'Modifier une cotisation';
$sousTitrePage = 'Consultez la cotisation et enregistrez son règlement.';
$utilisateur = $donnees['utilisateur'];
$cotisation = $donnees['cotisation'];
$erreurs = $donnees['erreurs'];

$moisFrancais = [
    1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
    7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
];
$horodatagePeriode = strtotime($cotisation['periode']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier une cotisation — Club Pulse</title>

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
          <h2 id="titre-formulaire">Informations de la cotisation</h2>
        </div>

        <!-- INFORMATIONS NON MODIFIABLES -->
        <dl class="cp-cotisation-summary">
          <div>
            <dt>Membre</dt>
            <dd><?= htmlspecialchars($cotisation['prenom'] . ' ' . $cotisation['nom']) ?></dd>
          </div>

          <div>
            <dt>Période</dt>
            <dd><?= $moisFrancais[(int) date('n', $horodatagePeriode)] . ' ' . date('Y', $horodatagePeriode) ?></dd>
          </div>

          <div>
            <dt>Montant</dt>
            <dd><?= number_format((float) $cotisation['montant'], 2, ',', ' ') ?> €</dd>
          </div>

          <div>
            <dt>Échéance</dt>
            <dd>
              <time datetime="<?= $cotisation['date_echeance'] ?>"><?= date('d/m/Y', strtotime($cotisation['date_echeance'])) ?></time>
            </dd>
          </div>
        </dl>

        <form method="post" novalidate>

          <!-- STATUT -->
          <div class="cp-admin-form-field">
            <label for="statut" class="form-label">Statut</label>

            <select id="statut" name="statut" class="form-select" aria-describedby="aide-statut">
              <option value="non payée" <?= $cotisation['statut'] === 'non payée' ? 'selected' : '' ?>>Non payée</option>
              <option value="payée" <?= $cotisation['statut'] === 'payée' ? 'selected' : '' ?>>Payée</option>
            </select>

            <p id="aide-statut" class="cp-admin-form-hint">
              La date de paiement est obligatoire pour une cotisation payée.
            </p>
          </div>

          <!-- VISIBLE UNIQUEMENT SI PAYÉE -->
          <div id="blocDatePaiement" class="cp-admin-form-field" <?= $cotisation['statut'] !== 'payée' ? 'hidden' : '' ?>>
            <label for="date_paiement" class="form-label">Date de paiement</label>

            <input
              type="date"
              id="date_paiement"
              name="date_paiement"
              class="form-control<?= isset($erreurs['date_paiement']) ? ' is-invalid' : '' ?>"
              value="<?= htmlspecialchars($cotisation['date_paiement'] ?? date('Y-m-d')) ?>"
            >

            <?php if (isset($erreurs['date_paiement'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['date_paiement']) ?></div>
            <?php endif; ?>
          </div>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="cotisations.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Enregistrer les modifications</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <script>
    const statut = document.getElementById("statut");
    const blocPaiement = document.getElementById("blocDatePaiement");

    function actualiserPaiement() {
      blocPaiement.hidden = statut.value !== "payée";
    }

    statut.addEventListener("change", actualiserPaiement);
  </script>

</body>
</html>
