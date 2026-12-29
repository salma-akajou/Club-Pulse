<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/MembresControleur.php';

$controleur = new MembresControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'membres';
$titrePage = 'Membres';
$sousTitrePage = 'Consultez les membres et gérez leur affectation et leur compte.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Membres — Club Pulse</title>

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

    <main class="cp-admin-members-page">

      <?php if (($_GET['succes_activation'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Le compte a bien été activé.</p>
      <?php elseif (($_GET['succes_desactivation'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Le compte a bien été désactivé.</p>
      <?php endif; ?>

      <!-- RECHERCHE ET FILTRES -->
      <section class="cp-admin-panel cp-members-filters" aria-label="Rechercher et filtrer les membres">
        <div class="row g-3">

          <div class="col-lg-4">
            <label for="rechercheMembre" class="form-label">Recherche</label>

            <input
              type="search"
              id="rechercheMembre"
              class="form-control"
              placeholder="Rechercher un membre…"
            >
          </div>

          <div class="col-md-6 col-lg-4">
            <label for="activiteMembre" class="form-label">Activité</label>

            <select id="activiteMembre" class="form-select">
              <option value="toutes">Toutes les activités</option>
              <?php foreach ($donnees['activites'] as $activite): ?>
                <option value="<?= htmlspecialchars(mb_strtolower($activite['nom'])) ?>">
                  <?= htmlspecialchars($activite['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6 col-lg-4">
            <label for="statutMembre" class="form-label">Statut du compte</label>

            <select id="statutMembre" class="form-select">
              <option value="tous">Tous les statuts</option>
              <option value="actif">Actif</option>
              <option value="desactive">Désactivé</option>
            </select>
          </div>

        </div>
      </section>

      <!-- LISTE -->
      <section class="cp-admin-panel" aria-labelledby="titre-membres">

        <div class="cp-admin-panel-header">
          <h2 id="titre-membres">Les membres du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-members-table">

            <caption class="visually-hidden">Liste des membres, groupes et statuts des comptes.</caption>

            <thead>
              <tr>
                <th scope="col">Nom complet</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Groupe</th>
                <th scope="col">Statut</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeMembres">

              <?php foreach ($donnees['membres'] as $membre): ?>
                <tr
                  data-activite="<?= htmlspecialchars(mb_strtolower($membre['activite_nom'])) ?>"
                  data-statut="<?= $membre['est_actif'] ? 'actif' : 'desactive' ?>"
                >
                  <td class="cp-member-name-cell"><?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?></td>
                  <td><?= htmlspecialchars($membre['email']) ?></td>
                  <td><?= htmlspecialchars($membre['groupe_nom']) ?></td>
                  <td>
                    <?php if ($membre['est_actif']): ?>
                      <span class="cp-admin-badge cp-account-active">Actif</span>
                    <?php else: ?>
                      <span class="cp-admin-badge cp-account-disabled">Désactivé</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="cp-member-row-actions">
                      <a
                        href="modifier-membre.php?id=<?= (int) $membre['id_utilisateur'] ?>"
                        class="cp-member-edit-button"
                        aria-label="Modifier <?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <form method="post" class="cp-member-power-form">
                        <input type="hidden" name="action" value="basculer_activation">
                        <input type="hidden" name="id_utilisateur" value="<?= (int) $membre['id_utilisateur'] ?>">

                        <?php if ($membre['est_actif']): ?>
                          <button
                            type="submit"
                            class="cp-member-power-button"
                            aria-label="Désactiver le compte de <?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?>"
                            title="Désactiver"
                          >
                            <i class="bi bi-power" aria-hidden="true"></i>
                          </button>
                        <?php else: ?>
                          <button
                            type="submit"
                            class="cp-member-power-button cp-member-reactivate"
                            aria-label="Activer le compte de <?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?>"
                            title="Activer"
                          >
                            <i class="bi bi-power" aria-hidden="true"></i>
                          </button>
                        <?php endif; ?>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucunMembre" hidden>
                <td colspan="5" class="cp-members-empty">Aucun membre ne correspond à votre recherche.</td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatMembres" class="visually-hidden" role="status"></p>

        <p class="cp-members-note">
          Les comptes désactivés conservent leurs données et ne peuvent plus se connecter.
        </p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const recherche = document.getElementById("rechercheMembre");
    const filtreActivite = document.getElementById("activiteMembre");
    const filtreStatut = document.getElementById("statutMembre");

    const lignes = document.querySelectorAll("#listeMembres tr[data-activite]");

    const messageVide = document.getElementById("aucunMembre");
    const resultat = document.getElementById("resultatMembres");

    function filtrerMembres() {
      const texte = recherche.value.trim().toLowerCase();
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const bonneActivite =
          filtreActivite.value === "toutes" || ligne.dataset.activite === filtreActivite.value;

        const bonStatut =
          filtreStatut.value === "tous" || ligne.dataset.statut === filtreStatut.value;

        const correspondTexte =
          texte === "" ||
          ligne.cells[0].textContent.toLowerCase().includes(texte) ||
          ligne.cells[1].textContent.toLowerCase().includes(texte);

        const visible = bonneActivite && bonStatut && correspondTexte;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " membre(s) affiché(s).";
    }

    recherche.addEventListener("input", filtrerMembres);
    filtreActivite.addEventListener("change", filtrerMembres);
    filtreStatut.addEventListener("change", filtrerMembres);
  </script>

</body>
</html>
