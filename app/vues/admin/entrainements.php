<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/EntrainementsControleur.php';

$controleur = new EntrainementsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'entrainements';
$titrePage = 'Entraînements';
$sousTitrePage = 'Consultez le planning et gérez les séances.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Entraînements — Club Pulse</title>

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

    <main class="cp-admin-training-page">

      <?php if (($_GET['succes'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’entraînement a bien été ajouté.</p>
      <?php elseif (($_GET['succes_modification'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’entraînement a bien été modifié.</p>
      <?php endif; ?>

      <!-- FILTRES ET AJOUT -->
      <section class="cp-admin-panel cp-admin-training-toolbar" aria-label="Filtrer ou ajouter un entraînement">

        <div class="cp-admin-training-filters">

          <div class="cp-admin-training-filter">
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

          <div class="cp-admin-training-filter">
            <label for="filtreStatut">Statut</label>

            <select id="filtreStatut" class="form-select">
              <option value="tous">Tous les statuts</option>
              <option value="prévu">Prévu</option>
              <option value="annulé">Annulé</option>
            </select>
          </div>

        </div>

        <a href="ajouter-entrainement.php" class="cp-admin-orange-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un entraînement
        </a>

      </section>

      <!-- PLANNING -->
      <section class="cp-admin-panel" aria-labelledby="titre-planning">

        <div class="cp-admin-panel-header">
          <h2 id="titre-planning">Le planning du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-admin-training-table">

            <caption class="visually-hidden">Planning des entraînements avec les groupes, lieux, entraîneurs et statuts.</caption>

            <thead>
              <tr>
                <th scope="col">Date</th>
                <th scope="col">Horaire</th>
                <th scope="col">Groupe</th>
                <th scope="col">Lieu</th>
                <th scope="col">Entraîneur</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeEntrainements">

              <?php foreach ($donnees['entrainements'] as $entrainement): ?>
                <tr data-groupe="<?= (int) $entrainement['id_groupe'] ?>" data-statut="<?= htmlspecialchars($entrainement['statut']) ?>">
                  <td>
                    <time datetime="<?= $entrainement['date_seance'] ?>"><?= date('d/m/Y', strtotime($entrainement['date_seance'])) ?></time>
                  </td>
                  <td><?= substr($entrainement['heure_debut'], 0, 5) ?> – <?= substr($entrainement['heure_fin'], 0, 5) ?></td>
                  <td><?= htmlspecialchars($entrainement['activite_nom'] . ' — ' . $entrainement['groupe_nom']) ?></td>
                  <td><?= htmlspecialchars($entrainement['lieu']) ?></td>
                  <td><?= htmlspecialchars($entrainement['nom_entraineur']) ?></td>
                  <td>
                    <?php if ($entrainement['statut'] === 'prévu'): ?>
                      <span class="cp-admin-badge cp-admin-badge-planned">Prévu</span>
                    <?php else: ?>
                      <span class="cp-admin-badge cp-admin-training-cancelled">Annulé</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <a
                      href="modifier-entrainement.php?id=<?= (int) $entrainement['id_entrainement'] ?>"
                      class="cp-admin-training-edit"
                      aria-label="Modifier la séance du <?= date('d/m/Y', strtotime($entrainement['date_seance'])) ?>"
                      title="Modifier"
                    >
                      <i class="bi bi-pencil" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucunEntrainement" hidden>
                <td colspan="7" class="cp-admin-training-empty">Aucun entraînement pour les filtres sélectionnés.</td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatEntrainements" class="visually-hidden" role="status"></p>

        <p class="cp-admin-training-note">Une séance annulée reste visible dans le planning.</p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreGroupe = document.getElementById("filtreGroupe");
    const filtreStatut = document.getElementById("filtreStatut");
    const lignes = document.querySelectorAll("#listeEntrainements tr[data-groupe]");
    const messageVide = document.getElementById("aucunEntrainement");
    const resultat = document.getElementById("resultatEntrainements");

    function filtrerEntrainements() {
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
      resultat.textContent = nombreVisible + " entraînement(s) affiché(s).";
    }

    filtreGroupe.addEventListener("change", filtrerEntrainements);
    filtreStatut.addEventListener("change", filtrerEntrainements);
  </script>

</body>
</html>
