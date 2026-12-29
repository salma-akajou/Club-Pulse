<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/DemandesAdhesionControleur.php';

$controleur = new DemandesAdhesionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'demandes-adhesion';
$titrePage = 'Demandes d’adhésion';
$sousTitrePage = 'Consultez et traitez les demandes reçues.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Demandes d’adhésion — Club Pulse</title>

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

    <main class="cp-requests-page">

      <!-- FILTRES -->
      <section class="cp-admin-panel cp-requests-filters" aria-label="Filtrer les demandes">
        <div class="row g-3">

          <div class="col-md-6">
            <label for="filtreActivite" class="form-label">Activité</label>

            <select id="filtreActivite" class="form-select">
              <option value="toutes">Toutes les activités</option>
              <?php foreach ($donnees['activites'] as $activite): ?>
                <option value="<?= htmlspecialchars(mb_strtolower($activite['nom'])) ?>">
                  <?= htmlspecialchars($activite['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label for="filtreStatut" class="form-label">Statut</label>

            <select id="filtreStatut" class="form-select">
              <option value="tous">Tous les statuts</option>
              <option value="en attente">En attente</option>
              <option value="acceptée">Acceptée</option>
              <option value="refusée">Refusée</option>
            </select>
          </div>

        </div>
      </section>

      <!-- TABLEAU -->
      <section class="cp-admin-panel" aria-labelledby="titre-demandes">

        <div class="cp-admin-panel-header">
          <h2 id="titre-demandes">Les demandes reçues</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-requests-table">

            <caption class="visually-hidden">Demandes d’adhésion au club et leur statut de traitement.</caption>

            <thead>
              <tr>
                <th scope="col">Nom complet</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Activité</th>
                <th scope="col">Date</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-center">Action</th>
              </tr>
            </thead>

            <tbody id="listeDemandes">

              <?php foreach ($donnees['demandes'] as $demande): ?>
                <tr data-activite="<?= htmlspecialchars(mb_strtolower($demande['activite_nom'])) ?>" data-statut="<?= htmlspecialchars($demande['statut']) ?>">
                  <td class="cp-request-name"><?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?></td>
                  <td><?= htmlspecialchars($demande['email']) ?></td>
                  <td><?= htmlspecialchars($demande['activite_nom']) ?></td>
                  <td>
                    <time datetime="<?= date('Y-m-d', strtotime($demande['date_demande'])) ?>">
                      <?= date('d/m/Y', strtotime($demande['date_demande'])) ?>
                    </time>
                  </td>
                  <td>
                    <?php if ($demande['statut'] === 'en attente'): ?>
                      <span class="cp-admin-badge cp-request-pending">En attente</span>
                    <?php elseif ($demande['statut'] === 'acceptée'): ?>
                      <span class="cp-admin-badge cp-request-accepted">Acceptée</span>
                    <?php else: ?>
                      <span class="cp-admin-badge cp-request-refused">Refusée</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <a
                      href="detail-demande.php?id=<?= (int) $demande['id_demande'] ?>"
                      class="cp-request-view"
                      aria-label="Consulter la demande de <?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?>"
                      title="Consulter"
                    >
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>

              <!-- AUCUN RÉSULTAT -->
              <tr id="aucuneDemande" hidden>
                <td colspan="6" class="cp-requests-empty">Aucune demande pour les filtres sélectionnés.</td>
              </tr>

            </tbody>

          </table>
        </div>

        <p id="resultatFiltrage" class="visually-hidden" role="status"></p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreActivite = document.getElementById("filtreActivite");
    const filtreStatut = document.getElementById("filtreStatut");

    const lignes = document.querySelectorAll("#listeDemandes tr[data-activite]");

    const messageVide = document.getElementById("aucuneDemande");
    const resultat = document.getElementById("resultatFiltrage");

    function filtrerDemandes() {
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const bonneActivite =
          filtreActivite.value === "toutes" || ligne.dataset.activite === filtreActivite.value;

        const bonStatut =
          filtreStatut.value === "tous" || ligne.dataset.statut === filtreStatut.value;

        const visible = bonneActivite && bonStatut;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " demande(s) affichée(s).";
    }

    filtreActivite.addEventListener("change", filtrerDemandes);
    filtreStatut.addEventListener("change", filtrerDemandes);
  </script>

</body>
</html>
