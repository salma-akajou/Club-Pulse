<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/GroupesControleur.php';

$controleur = new GroupesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'groupes';
$titrePage = 'Groupes';
$sousTitrePage = 'Gérez les groupes rattachés à chaque activité.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Groupes — Club Pulse</title>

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

    <main class="cp-admin-groups-page">

      <?php if (($_GET['succes'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Le groupe a bien été ajouté.</p>
      <?php elseif (($_GET['succes_modification'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Le groupe a bien été modifié.</p>
      <?php elseif (($_GET['succes_suppression'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Le groupe a bien été supprimé.</p>
      <?php endif; ?>

      <!-- FILTRE ET AJOUT -->
      <section class="cp-admin-panel cp-admin-groups-toolbar" aria-label="Filtrer ou ajouter un groupe">

        <div class="cp-admin-groups-filter">
          <label for="filtreActivite">Activité</label>

          <select id="filtreActivite" class="form-select">
            <option value="toutes">Toutes les activités</option>
            <?php foreach ($donnees['activites'] as $activite): ?>
              <option value="<?= htmlspecialchars(mb_strtolower($activite['nom'])) ?>">
                <?= htmlspecialchars($activite['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <a href="ajouter-groupe.php" class="cp-admin-orange-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un groupe
        </a>

      </section>

      <!-- LISTE DES GROUPES -->
      <section class="cp-admin-panel" aria-labelledby="titre-groupes">

        <div class="cp-admin-panel-header">
          <h2 id="titre-groupes">Les groupes du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-admin-groups-table">

            <caption class="visually-hidden">Groupes du club, activités associées et nombre de membres.</caption>

            <thead>
              <tr>
                <th scope="col">Nom du groupe</th>
                <th scope="col">Activité</th>
                <th scope="col" class="text-center">Membres</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeGroupes">

              <?php foreach ($donnees['groupes'] as $groupe): ?>
                <tr data-activite="<?= htmlspecialchars(mb_strtolower($groupe['activite_nom'])) ?>">
                  <td class="cp-admin-group-name"><?= htmlspecialchars($groupe['activite_nom'] . ' — ' . $groupe['nom']) ?></td>
                  <td><span class="cp-admin-group-activity"><?= htmlspecialchars($groupe['activite_nom']) ?></span></td>
                  <td class="cp-admin-group-count"><?= (int) $groupe['nombre_membres'] ?></td>
                  <td>
                    <div class="cp-admin-group-actions">
                      <a
                        href="detail-groupe.php?id=<?= (int) $groupe['id_groupe'] ?>"
                        class="cp-admin-action-button"
                        aria-label="Consulter <?= htmlspecialchars($groupe['activite_nom'] . ' — ' . $groupe['nom']) ?>"
                        title="Consulter"
                      >
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </a>

                      <a
                        href="modifier-groupe.php?id=<?= (int) $groupe['id_groupe'] ?>"
                        class="cp-admin-action-button"
                        aria-label="Modifier <?= htmlspecialchars($groupe['activite_nom'] . ' — ' . $groupe['nom']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <?php if ((int) $groupe['nombre_membres'] === 0 && (int) $groupe['nombre_entrainements'] === 0): ?>
                        <form method="post" onsubmit="return confirm('Supprimer définitivement ce groupe ?');">
                          <input type="hidden" name="action" value="supprimer">
                          <input type="hidden" name="id_groupe" value="<?= (int) $groupe['id_groupe'] ?>">

                          <button
                            type="submit"
                            class="cp-admin-action-button"
                            aria-label="Supprimer <?= htmlspecialchars($groupe['activite_nom'] . ' — ' . $groupe['nom']) ?>"
                            title="Supprimer"
                          >
                            <i class="bi bi-trash" aria-hidden="true"></i>
                          </button>
                        </form>
                      <?php else: ?>
                        <button
                          type="button"
                          class="cp-admin-action-button"
                          aria-label="Suppression impossible : ce groupe contient des membres ou des entraînements"
                          title="Ce groupe contient des membres ou des entraînements"
                          disabled
                        >
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucunGroupe" hidden>
                <td colspan="4" class="cp-admin-groups-empty">Aucun groupe pour cette activité.</td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatGroupes" class="visually-hidden" role="status"></p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreActivite = document.getElementById("filtreActivite");
    const lignes = document.querySelectorAll("#listeGroupes tr[data-activite]");
    const messageVide = document.getElementById("aucunGroupe");
    const resultat = document.getElementById("resultatGroupes");

    function filtrerGroupes() {
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const visible = filtreActivite.value === "toutes" || ligne.dataset.activite === filtreActivite.value;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " groupe(s) affiché(s).";
    }

    filtreActivite.addEventListener("change", filtrerGroupes);
  </script>

</body>
</html>
