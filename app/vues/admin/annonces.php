<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/AnnoncesControleur.php';

$controleur = new AnnoncesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'annonces';
$titrePage = 'Annonces';
$sousTitrePage = 'Gérez les annonces publiées sur le site.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Annonces — Club Pulse</title>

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

    <main class="cp-admin-news-page">

      <?php if (($_GET['succes'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’annonce a bien été ajoutée.</p>
      <?php elseif (($_GET['succes_modification'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’annonce a bien été modifiée.</p>
      <?php elseif (($_GET['succes_suppression'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’annonce a bien été supprimée.</p>
      <?php endif; ?>

      <!-- FILTRE ET AJOUT -->
      <section class="cp-admin-panel cp-admin-news-toolbar" aria-label="Filtrer ou ajouter une annonce">

        <div class="cp-admin-news-filter">
          <label for="visibilite">Visibilité</label>

          <select id="visibilite" class="form-select">
            <option value="toutes">Toutes les annonces</option>
            <option value="publique">Publiques</option>
            <option value="membres">Réservées aux membres</option>
          </select>
        </div>

        <a href="ajouter-annonce.php" class="cp-admin-orange-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter une annonce
        </a>

      </section>

      <!-- LISTE -->
      <section class="cp-admin-panel" aria-labelledby="titre-annonces">

        <div class="cp-admin-panel-header">
          <h2 id="titre-annonces">Les annonces du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-admin-news-table">

            <caption class="visually-hidden">Annonces du club avec leur date de publication et leur visibilité.</caption>

            <thead>
              <tr>
                <th scope="col">Titre</th>
                <th scope="col">Date de publication</th>
                <th scope="col">Visibilité</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeAnnonces">

              <?php foreach ($donnees['annonces'] as $annonce): ?>
                <tr data-visibilite="<?= htmlspecialchars($annonce['visibilite']) ?>">
                  <td class="cp-admin-news-title"><?= htmlspecialchars($annonce['titre']) ?></td>
                  <td>
                    <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                      <?= date('d/m/Y', strtotime($annonce['date_publication'])) ?>
                    </time>
                  </td>
                  <td>
                    <?php if ($annonce['visibilite'] === 'publique'): ?>
                      <span class="cp-admin-badge cp-news-public">Publique</span>
                    <?php else: ?>
                      <span class="cp-admin-badge cp-news-members">Membres</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="cp-admin-news-actions">
                      <a
                        href="modifier-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                        class="cp-news-edit"
                        aria-label="Modifier : <?= htmlspecialchars($annonce['titre']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <form method="post" onsubmit="return confirm('Supprimer définitivement cette annonce ?');">
                        <input type="hidden" name="action" value="supprimer">
                        <input type="hidden" name="id_annonce" value="<?= (int) $annonce['id_annonce'] ?>">

                        <button
                          type="submit"
                          class="cp-news-delete"
                          aria-label="Supprimer : <?= htmlspecialchars($annonce['titre']) ?>"
                          title="Supprimer"
                        >
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <tr id="aucuneAnnonce" hidden>
                <td colspan="4" class="cp-admin-news-empty">Aucune annonce pour ce filtre.</td>
              </tr>

            </tbody>
          </table>
        </div>

        <p id="resultatAnnonces" class="visually-hidden" role="status"></p>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

  <!-- Filtrage côté client -->
  <script>
    const filtreVisibilite = document.getElementById("visibilite");
    const lignes = document.querySelectorAll("#listeAnnonces tr[data-visibilite]");
    const messageVide = document.getElementById("aucuneAnnonce");
    const resultat = document.getElementById("resultatAnnonces");

    function filtrerAnnonces() {
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const visible = filtreVisibilite.value === "toutes" || ligne.dataset.visibilite === filtreVisibilite.value;

        ligne.hidden = !visible;

        if (visible) {
          nombreVisible++;
        }
      });

      messageVide.hidden = nombreVisible > 0;
      resultat.textContent = nombreVisible + " annonce(s) affichée(s).";
    }

    filtreVisibilite.addEventListener("change", filtrerAnnonces);
  </script>

</body>
</html>
