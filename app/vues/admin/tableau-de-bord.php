<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/TableauDeBordControleur.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'tableau-de-bord';
$titrePage = 'Tableau de bord';
$sousTitrePage = 'Bienvenue ' . htmlspecialchars($donnees['utilisateur']['prenom']) . ', voici un aperçu de la vie du club.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Administration — Club Pulse</title>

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

    <main class="cp-admin-dashboard">

      <!-- INDICATEURS -->
      <section aria-label="Résumé de l’activité du club">
        <div class="row g-3 g-xl-4">

          <div class="col-sm-6 col-xl-3">
            <article class="cp-admin-stat">
              <i class="bi bi-people" aria-hidden="true"></i>

              <div>
                <h2>Membres actifs</h2>
                <p class="cp-admin-stat-value"><?= $donnees['nombreMembresActifs'] ?></p>
                <p class="cp-admin-stat-detail">Répartis sur <?= $donnees['nombreGroupes'] ?> groupes</p>
              </div>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="cp-admin-stat">
              <i class="bi bi-collection" aria-hidden="true"></i>

              <div>
                <h2>Groupes</h2>
                <p class="cp-admin-stat-value"><?= $donnees['nombreGroupes'] ?></p>
                <p class="cp-admin-stat-detail">Pour <?= $donnees['nombreActivites'] ?> activités sportives</p>
              </div>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="cp-admin-stat">
              <i class="bi bi-clipboard-check" aria-hidden="true"></i>

              <div>
                <h2>Demandes en attente</h2>
                <p class="cp-admin-stat-value"><?= $donnees['nombreDemandesEnAttente'] ?></p>
                <p class="cp-admin-stat-detail">À traiter</p>
              </div>
            </article>
          </div>

          <div class="col-sm-6 col-xl-3">
            <article class="cp-admin-stat">
              <i class="bi bi-wallet2" aria-hidden="true"></i>

              <div>
                <h2>Cotisations non payées</h2>
                <p class="cp-admin-stat-value"><?= $donnees['resumeCotisations']['nombre'] ?></p>
                <p class="cp-admin-stat-detail">
                  <?= number_format((float) $donnees['resumeCotisations']['total'], 2, ',', ' ') ?> € à régler
                </p>
              </div>
            </article>
          </div>

        </div>
      </section>

      <!-- DEMANDES D’ADHÉSION -->
      <section class="cp-admin-panel" aria-labelledby="titre-demandes">

        <div class="cp-admin-panel-header">
          <h2 id="titre-demandes">Demandes d’adhésion en attente</h2>

          <a href="demandes-adhesion.php" class="cp-admin-text-link">
            Voir les demandes
            <span aria-hidden="true">→</span>
          </a>
        </div>

        <?php if (empty($donnees['demandesEnAttente'])): ?>
          <p class="cp-admin-stat-detail">Aucune demande en attente.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table cp-admin-table">
              <caption class="visually-hidden">Les dernières demandes d’adhésion en attente de traitement.</caption>

              <thead>
                <tr>
                  <th scope="col">Nom</th>
                  <th scope="col">Activité</th>
                  <th scope="col">Date de demande</th>
                  <th scope="col" class="text-center">Action</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($donnees['demandesEnAttente'] as $demande): ?>
                  <tr>
                    <td><?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?></td>
                    <td><?= htmlspecialchars($demande['activite_nom']) ?></td>
                    <td>
                      <time datetime="<?= date('Y-m-d', strtotime($demande['date_demande'])) ?>">
                        <?= date('d/m/Y', strtotime($demande['date_demande'])) ?>
                      </time>
                    </td>
                    <td class="text-center">
                      <a
                        href="detail-demande.php?id=<?= (int) $demande['id_demande'] ?>"
                        class="cp-admin-icon-link"
                        aria-label="Consulter la demande de <?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?>"
                        title="Consulter"
                      >
                        <i class="bi bi-eye" aria-hidden="true"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            </table>
          </div>
        <?php endif; ?>

      </section>

      <!-- PROCHAINS ENTRAÎNEMENTS -->
      <section class="cp-admin-panel" aria-labelledby="titre-entrainements">

        <div class="cp-admin-panel-header">
          <h2 id="titre-entrainements">Prochains entraînements</h2>

          <a href="entrainements.php" class="cp-admin-text-link">
            Voir le planning
            <span aria-hidden="true">→</span>
          </a>
        </div>

        <?php if (empty($donnees['prochainesSeances'])): ?>
          <p class="cp-admin-stat-detail">Aucun entraînement à venir.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table cp-admin-table">
              <caption class="visually-hidden">Les prochains entraînements prévus au club.</caption>

              <thead>
                <tr>
                  <th scope="col">Date</th>
                  <th scope="col">Horaire</th>
                  <th scope="col">Groupe</th>
                  <th scope="col">Lieu</th>
                  <th scope="col">Entraîneur</th>
                  <th scope="col" class="text-center">Statut</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($donnees['prochainesSeances'] as $seance): ?>
                  <tr>
                    <td>
                      <time datetime="<?= $seance['date_seance'] ?>">
                        <?= date('d/m/Y', strtotime($seance['date_seance'])) ?>
                      </time>
                    </td>
                    <td><?= substr($seance['heure_debut'], 0, 5) ?> – <?= substr($seance['heure_fin'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($seance['groupe_nom']) ?></td>
                    <td><?= htmlspecialchars($seance['lieu']) ?></td>
                    <td><?= htmlspecialchars($seance['nom_entraineur']) ?></td>
                    <td class="text-center">
                      <span class="cp-admin-badge cp-admin-badge-planned">Prévu</span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>

            </table>
          </div>
        <?php endif; ?>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
