<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/MesCotisationsControleur.php';

$controleur = new MesCotisationsControleur();
$donnees = $controleur->afficher();

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function dernierJourDuMois(string $periode): string
{
    return date('Y-m-t', strtotime($periode));
}

$pageActuelle = 'mes-cotisations';
$titrePage = 'Mes cotisations';
$sousTitrePage = 'Suivez vos cotisations et leur statut de paiement.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes cotisations — Club Pulse</title>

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

<body class="cp-member-page">

  <?php require __DIR__ . '/../../layouts/membre/sidebar.php'; ?>

  <div class="cp-member-main">

    <?php require __DIR__ . '/../../layouts/membre/header.php'; ?>

    <main class="cp-payments-page">

      <!-- RÉSUMÉ DES MONTANTS -->
      <section aria-label="Résumé de vos cotisations">
        <div class="row g-3 g-xl-4">

          <div class="col-md-4">
            <article class="cp-payment-stat">
              <i class="bi bi-wallet2" aria-hidden="true"></i>

              <div>
                <h2>Total des cotisations</h2>
                <p><?= number_format($donnees['totalMontant'], 2, ',', ' ') ?> €</p>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="cp-payment-stat">
              <i class="bi bi-wallet2" aria-hidden="true"></i>

              <div>
                <h2>Montant payé</h2>
                <p><?= number_format($donnees['totalPaye'], 2, ',', ' ') ?> €</p>
              </div>
            </article>
          </div>

          <div class="col-md-4">
            <article class="cp-payment-stat">
              <i class="bi bi-wallet2" aria-hidden="true"></i>

              <div>
                <h2>Reste à régler</h2>
                <p><?= number_format($donnees['resteAPayer'], 2, ',', ' ') ?> €</p>
              </div>
            </article>
          </div>

        </div>
      </section>

      <!-- INFORMATION -->
      <div class="cp-payments-notice">
        <i class="bi bi-info-circle" aria-hidden="true"></i>

        <p>
          Les règlements se font directement au club.
          L’administration met à jour le statut après paiement.
        </p>
      </div>

      <!-- HISTORIQUE -->
      <section class="cp-member-panel cp-payments-history" aria-labelledby="titre-historique">

        <div class="cp-payments-history-header">

          <h2 id="titre-historique">Historique des cotisations</h2>

          <div class="cp-payments-filter">
            <label for="statutCotisation">Statut</label>

            <select id="statutCotisation" class="form-select">
              <option value="toutes">Toutes les cotisations</option>
              <option value="payée">Payées</option>
              <option value="non payée">Non payées</option>
            </select>
          </div>

        </div>

        <div class="table-responsive">
          <table class="table cp-member-table cp-payments-table">

            <caption class="visually-hidden">
              Cotisations de <?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?> :
              périodes, montants, échéances et paiements.
            </caption>

            <thead>
              <tr>
                <th scope="col">Période</th>
                <th scope="col">Montant</th>
                <th scope="col">Échéance</th>
                <th scope="col">Statut</th>
                <th scope="col">Date de paiement</th>
              </tr>
            </thead>

            <tbody id="listeCotisations">

              <?php foreach ($donnees['cotisations'] as $cotisation): ?>
                <tr data-statut="<?= htmlspecialchars($cotisation['statut']) ?>">

                  <td>
                    <div class="cp-payment-period">
                      <time datetime="<?= $cotisation['periode'] ?>">
                        <?= date('d/m/Y', strtotime($cotisation['periode'])) ?>
                      </time>
                      <span>au</span>
                      <time datetime="<?= dernierJourDuMois($cotisation['periode']) ?>">
                        <?= date('d/m/Y', strtotime(dernierJourDuMois($cotisation['periode']))) ?>
                      </time>
                    </div>
                  </td>

                  <td class="cp-payment-table-amount">
                    <?= number_format((float) $cotisation['montant'], 2, ',', ' ') ?> €
                  </td>

                  <td>
                    <time datetime="<?= $cotisation['date_echeance'] ?>">
                      <?= date('d/m/Y', strtotime($cotisation['date_echeance'])) ?>
                    </time>
                  </td>

                  <td>
                    <?php if ($cotisation['statut'] === 'payée'): ?>
                      <span class="cp-member-badge cp-badge-paid">Payée</span>
                    <?php else: ?>
                      <span class="cp-member-badge cp-badge-unpaid">Non payée</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if ($cotisation['date_paiement'] !== null): ?>
                      <time datetime="<?= $cotisation['date_paiement'] ?>">
                        <?= date('d/m/Y', strtotime($cotisation['date_paiement'])) ?>
                      </time>
                    <?php else: ?>
                      <span aria-label="Aucun paiement enregistré">—</span>
                    <?php endif; ?>
                  </td>

                </tr>
              <?php endforeach; ?>

              <!-- AUCUN RÉSULTAT -->
              <tr id="aucuneCotisation" hidden>
                <td colspan="5" class="cp-payments-empty">
                  Aucune cotisation pour le statut sélectionné.
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatCotisations" class="visually-hidden" role="status"></p>

        <p class="cp-payments-footnote">
          La date de paiement apparaît une fois le règlement enregistré.
        </p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreStatut = document.getElementById("statutCotisation");

    const lignesCotisations = document.querySelectorAll("#listeCotisations tr[data-statut]");

    const messageVide = document.getElementById("aucuneCotisation");
    const resultat = document.getElementById("resultatCotisations");

    function filtrerCotisations() {
      let nombreVisible = 0;

      lignesCotisations.forEach(function (ligne) {
        const visible = filtreStatut.value === "toutes" || ligne.dataset.statut === filtreStatut.value;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " cotisation(s) affichée(s).";
    }

    filtreStatut.addEventListener("change", filtrerCotisations);
  </script>

</body>
</html>
