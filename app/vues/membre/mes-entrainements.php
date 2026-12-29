<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/MesEntrainementsControleur.php';

$controleur = new MesEntrainementsControleur();
$donnees = $controleur->afficher();

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

// Périodes réellement présentes dans le planning du groupe, pour le filtre.
$periodes = [];

foreach ($donnees['entrainements'] as $entrainement) {
    $periode = substr($entrainement['date_seance'], 0, 7); // "AAAA-MM"

    if (!isset($periodes[$periode])) {
        $horodatage = strtotime($entrainement['date_seance']);
        $periodes[$periode] = ucfirst($mois[(int) date('n', $horodatage)]) . ' ' . date('Y', $horodatage);
    }
}

ksort($periodes);

$pageActuelle = 'mes-entrainements';
$titrePage = 'Mes entraînements';
$sousTitrePage = 'Planning des séances de votre groupe.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes entraînements — Club Pulse</title>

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

    <main class="cp-training-page">

      <!-- RAPPEL DU GROUPE -->
      <section class="cp-member-panel cp-training-group" aria-labelledby="titre-groupe">

        <div class="cp-training-group-icon" aria-hidden="true">
          <i class="bi bi-people-fill"></i>
        </div>

        <div>
          <h2 id="titre-groupe"><?= htmlspecialchars($donnees['groupe']['nom']) ?></h2>
        </div>

      </section>

      <!-- FILTRES -->
      <section class="cp-member-panel cp-training-filters" aria-label="Filtrer les entraînements">
        <div class="row g-3">

          <div class="col-md-5">
            <label for="periode" class="form-label">Période</label>

            <select id="periode" class="form-select">
              <option value="toutes" selected>Toutes les périodes</option>
              <?php foreach ($periodes as $valeur => $libelle): ?>
                <option value="<?= htmlspecialchars($valeur) ?>"><?= htmlspecialchars($libelle) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-5">
            <label for="statut" class="form-label">Statut</label>

            <select id="statut" class="form-select">
              <option value="tous">Tous les statuts</option>
              <option value="prévu">Prévu</option>
              <option value="annulé">Annulé</option>
            </select>
          </div>

        </div>
      </section>

      <!-- PLANNING -->
      <section class="cp-member-panel cp-training-schedule" aria-labelledby="titre-planning">

        <div class="cp-training-schedule-header">
          <h2 id="titre-planning">Le planning du groupe</h2>

          <p>Dates, horaires, lieux et entraîneurs de vos séances.</p>
        </div>

        <div class="table-responsive">
          <table class="table cp-member-table cp-training-table">

            <caption class="visually-hidden">
              Planning des entraînements du groupe <?= htmlspecialchars($donnees['groupe']['nom']) ?>.
            </caption>

            <thead>
              <tr>
                <th scope="col">Date</th>
                <th scope="col">Horaire</th>
                <th scope="col">Lieu</th>
                <th scope="col">Entraîneur</th>
                <th scope="col">Statut</th>
              </tr>
            </thead>

            <tbody id="listeEntrainements">

              <?php foreach ($donnees['entrainements'] as $entrainement): ?>
                <?php $periode = substr($entrainement['date_seance'], 0, 7); ?>
                <tr data-periode="<?= htmlspecialchars($periode) ?>" data-statut="<?= htmlspecialchars($entrainement['statut']) ?>">
                  <td>
                    <time datetime="<?= $entrainement['date_seance'] ?>">
                      <?= date('d/m/Y', strtotime($entrainement['date_seance'])) ?>
                    </time>
                  </td>
                  <td><?= substr($entrainement['heure_debut'], 0, 5) ?> – <?= substr($entrainement['heure_fin'], 0, 5) ?></td>
                  <td><?= htmlspecialchars($entrainement['lieu']) ?></td>
                  <td><?= htmlspecialchars($entrainement['nom_entraineur']) ?></td>
                  <td>
                    <?php if ($entrainement['statut'] === 'prévu'): ?>
                      <span class="cp-member-badge cp-badge-planned">Prévu</span>
                    <?php else: ?>
                      <span class="cp-member-badge cp-badge-cancelled">Annulé</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>

              <!-- Message si aucun résultat -->
              <tr id="aucunEntrainement" hidden>
                <td colspan="5" class="cp-training-empty">
                  Aucun entraînement pour les filtres sélectionnés.
                </td>
              </tr>

            </tbody>

          </table>
        </div>

        <p id="resultatFiltrage" class="visually-hidden" role="status"></p>

        <!-- INFORMATION -->
        <div class="cp-training-notice">
          <i class="bi bi-info-circle" aria-hidden="true"></i>

          <p>
            Une séance annulée n’aura pas lieu.
            Pensez à consulter régulièrement votre planning.
          </p>
        </div>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtrePeriode = document.getElementById("periode");
    const filtreStatut = document.getElementById("statut");

    const lignes = document.querySelectorAll("#listeEntrainements tr[data-periode]");

    const messageVide = document.getElementById("aucunEntrainement");
    const resultat = document.getElementById("resultatFiltrage");

    function filtrerEntrainements() {
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const bonnePeriode =
          filtrePeriode.value === "toutes" || ligne.dataset.periode === filtrePeriode.value;

        const bonStatut =
          filtreStatut.value === "tous" || ligne.dataset.statut === filtreStatut.value;

        const visible = bonnePeriode && bonStatut;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " entraînement(s) affiché(s).";
    }

    filtrePeriode.addEventListener("change", filtrerEntrainements);
    filtreStatut.addEventListener("change", filtrerEntrainements);
  </script>

</body>
</html>
