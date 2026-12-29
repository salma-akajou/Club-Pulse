<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/CotisationsControleur.php';

$controleur = new CotisationsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'cotisations';
$titrePage = 'Cotisations';
$sousTitrePage = 'Consultez les cotisations et leurs règlements.';
$utilisateur = $donnees['utilisateur'];

$moisFrancais = [
    1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril', 5 => 'mai', 6 => 'juin',
    7 => 'juillet', 8 => 'août', 9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Cotisations — Club Pulse</title>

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

    <main class="cp-admin-payments-page">

      <?php if (isset($_GET['succes'])): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">
          <?= (int) $_GET['succes'] ?> cotisation(s) générée(s).
        </p>
      <?php elseif (($_GET['succes_paiement'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">La cotisation a bien été mise à jour.</p>
      <?php elseif (($_GET['succes_suppression'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">La cotisation a bien été supprimée.</p>
      <?php endif; ?>

      <!-- FILTRES ET AJOUT -->
      <section class="cp-admin-panel cp-admin-payments-toolbar" aria-label="Filtrer ou générer des cotisations">

        <div class="cp-admin-payments-filters">

          <div class="cp-admin-payments-filter">
            <label for="filtreGroupe">Groupe</label>

            <select id="filtreGroupe" class="form-select">
              <option value="tous">Tous les groupes</option>
              <?php foreach ($donnees['groupes'] as $groupe): ?>
                <option value="<?= (int) $groupe['id_groupe'] ?>">
                  <?= htmlspecialchars($groupe['activite_nom'] . ' — ' . $groupe['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="cp-admin-payments-filter">
            <label for="filtreStatut">Statut</label>

            <select id="filtreStatut" class="form-select">
              <option value="tous">Tous les statuts</option>
              <option value="payée">Payée</option>
              <option value="non payée">Non payée</option>
            </select>
          </div>

        </div>

        <a href="ajouter-cotisation.php" class="cp-admin-orange-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Générer les cotisations du mois
        </a>

      </section>

      <!-- TABLEAU -->
      <section class="cp-admin-panel" aria-labelledby="titre-cotisations">

        <div class="cp-admin-panel-header">
          <h2 id="titre-cotisations">Les cotisations du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-admin-payments-table">

            <caption class="visually-hidden">Cotisations des membres, échéances et dates de paiement.</caption>

            <thead>
              <tr>
                <th scope="col">Membre</th>
                <th scope="col">Période</th>
                <th scope="col">Montant</th>
                <th scope="col">Échéance</th>
                <th scope="col">Statut</th>
                <th scope="col">Date de paiement</th>
                <th scope="col" class="text-center">Action</th>
              </tr>
            </thead>

            <tbody id="listeCotisations">

              <?php foreach ($donnees['cotisations'] as $cotisation): ?>
                <?php
                  $horodatagePeriode = strtotime($cotisation['periode']);
                  $statutFiltre = $cotisation['statut'] === 'payée' ? 'payée' : 'non payée';
                ?>
                <tr data-groupe="<?= (int) $cotisation['id_groupe'] ?>" data-statut="<?= htmlspecialchars($statutFiltre) ?>">
                  <td class="cp-admin-payment-name"><?= htmlspecialchars($cotisation['prenom'] . ' ' . $cotisation['nom']) ?></td>
                  <td>
                    <time class="cp-admin-payment-period" datetime="<?= date('Y-m', $horodatagePeriode) ?>">
                      <?= $moisFrancais[(int) date('n', $horodatagePeriode)] . ' ' . date('Y', $horodatagePeriode) ?>
                    </time>
                  </td>
                  <td class="cp-admin-payment-amount"><?= number_format((float) $cotisation['montant'], 2, ',', ' ') ?> €</td>
                  <td><time datetime="<?= $cotisation['date_echeance'] ?>"><?= date('d/m/Y', strtotime($cotisation['date_echeance'])) ?></time></td>
                  <td>
                    <?php if ($cotisation['statut'] === 'payée'): ?>
                      <span class="cp-admin-badge cp-admin-payment-paid">Payée</span>
                    <?php else: ?>
                      <span class="cp-admin-badge cp-admin-payment-unpaid">Non payée</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <?php if ($cotisation['date_paiement'] !== null): ?>
                      <time datetime="<?= $cotisation['date_paiement'] ?>"><?= date('d/m/Y', strtotime($cotisation['date_paiement'])) ?></time>
                    <?php else: ?>
                      <span aria-label="Aucun paiement enregistré">—</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <div class="cp-admin-payment-actions">
                      <a
                        href="modifier-cotisation.php?id=<?= (int) $cotisation['id_cotisation'] ?>"
                        class="cp-admin-payment-edit"
                        aria-label="Modifier la cotisation de <?= htmlspecialchars($cotisation['prenom'] . ' ' . $cotisation['nom']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <form method="post" onsubmit="return confirm('Supprimer définitivement cette cotisation ?');">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_cotisation" value="<?= (int) $cotisation['id_cotisation'] ?>">

                        <button
                          type="submit"
                          class="cp-admin-payment-edit"
                          aria-label="Supprimer la cotisation de <?= htmlspecialchars($cotisation['prenom'] . ' ' . $cotisation['nom']) ?>"
                          title="Supprimer"
                        >
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucuneCotisation" hidden>
                <td colspan="7" class="cp-admin-payments-empty">Aucune cotisation pour les filtres sélectionnés.</td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatCotisations" class="visually-hidden" role="status"></p>

        <p class="cp-admin-payments-note">
          Une cotisation payée possède toujours une date de paiement.
        </p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreGroupe = document.getElementById("filtreGroupe");
    const filtreStatut = document.getElementById("filtreStatut");
    const lignes = document.querySelectorAll("#listeCotisations tr[data-groupe]");
    const messageVide = document.getElementById("aucuneCotisation");
    const resultat = document.getElementById("resultatCotisations");

    function filtrerCotisations() {
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const bonGroupe = filtreGroupe.value === "tous" || ligne.dataset.groupe === filtreGroupe.value;
        const bonStatut = filtreStatut.value === "tous" || ligne.dataset.statut === filtreStatut.value;
        const visible = bonGroupe && bonStatut;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " cotisation(s) affichée(s).";
    }

    filtreGroupe.addEventListener("change", filtrerCotisations);
    filtreStatut.addEventListener("change", filtrerCotisations);
  </script>

</body>
</html>
