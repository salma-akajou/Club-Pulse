<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/ActivitesControleur.php';

$controleur = new ActivitesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'activites';
$titrePage = 'Activités';
$sousTitrePage = 'Gérez les activités sportives proposées par le club.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Activités — Club Pulse</title>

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

    <main class="cp-admin-activities">

      <!-- AJOUT -->
      <div class="cp-admin-activities-toolbar">
        <a href="ajouter-activite.php" class="cp-admin-orange-button">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter une activité
        </a>
      </div>

      <?php if (($_GET['succes'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’activité a bien été ajoutée.</p>
      <?php elseif (($_GET['succes_modification'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’activité a bien été modifiée.</p>
      <?php elseif (($_GET['succes_suppression'] ?? '') === '1'): ?>
        <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">L’activité a bien été supprimée.</p>
      <?php endif; ?>

      <!-- LISTE -->
      <section class="cp-admin-panel cp-admin-activities-panel" aria-labelledby="titre-activites">

        <div class="cp-admin-panel-header">
          <h2 id="titre-activites">Les activités du club</h2>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-admin-activities-table">

            <caption class="visually-hidden">Liste des activités, leur tarif mensuel et le nombre de groupes associés.</caption>

            <thead>
              <tr>
                <th scope="col">Activité</th>
                <th scope="col">Description</th>
                <th scope="col" class="text-center">Tarif mensuel</th>
                <th scope="col" class="text-center">Groupes</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($donnees['activites'] as $activite): ?>
                <tr>
                  <td>
                    <div class="cp-admin-activity-identity">
                      <img src="../../assets/images/<?= htmlspecialchars($activite['image']) ?>" alt="" width="150" height="95" loading="lazy">
                      <h3><?= htmlspecialchars($activite['nom']) ?></h3>
                    </div>
                  </td>

                  <td class="cp-admin-activity-description"><?= htmlspecialchars($activite['description']) ?></td>

                  <td class="cp-admin-activity-tarif"><?= number_format((float) $activite['tarif_mensuel'], 2, ',', ' ') ?> €</td>

                  <td class="cp-admin-activity-count"><?= (int) $activite['nombre_groupes'] ?></td>

                  <td>
                    <div class="cp-admin-activity-actions">

                      <a
                        href="modifier-activite.php?id=<?= (int) $activite['id_activite'] ?>"
                        class="cp-admin-action-button"
                        aria-label="Modifier l’activité <?= htmlspecialchars($activite['nom']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <?php if ((int) $activite['nombre_groupes'] === 0 && (int) $activite['nombre_demandes'] === 0): ?>
                        <form method="post" onsubmit="return confirm('Supprimer définitivement cette activité ?');">
                          <input type="hidden" name="action" value="supprimer">
                          <input type="hidden" name="id_activite" value="<?= (int) $activite['id_activite'] ?>">

                          <button
                            type="submit"
                            class="cp-admin-action-button"
                            aria-label="Supprimer l’activité <?= htmlspecialchars($activite['nom']) ?>"
                            title="Supprimer"
                          >
                            <i class="bi bi-trash" aria-hidden="true"></i>
                          </button>
                        </form>
                      <?php else: ?>
                        <button
                          type="button"
                          class="cp-admin-action-button"
                          aria-label="Suppression impossible : <?= htmlspecialchars($activite['nom']) ?> possède des groupes ou des demandes"
                          title="Cette activité possède des groupes ou a reçu des demandes d’adhésion"
                          disabled
                        >
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      <?php endif; ?>

                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

            </tbody>

          </table>
        </div>

        <!-- RÈGLE DE SUPPRESSION -->
        <div class="cp-admin-activities-notice">
          <i class="bi bi-info-circle" aria-hidden="true"></i>
          <p>Une activité associée à un groupe ne peut pas être supprimée.</p>
        </div>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
