<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/DetailGroupeControleur.php';

$controleur = new DetailGroupeControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: groupes.php');
    exit;
}

$pageActuelle = 'groupes';
$titrePage = 'Détail du groupe';
$sousTitrePage = 'Consultez les informations et les membres du groupe.';
$utilisateur = $donnees['utilisateur'];
$groupe = $donnees['groupe'];
$activite = $donnees['activite'];
$membres = $donnees['membres'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail du groupe — Club Pulse</title>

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

    <main class="cp-admin-group-detail">

      <a href="groupes.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux groupes
      </a>

      <!-- INFORMATIONS DU GROUPE -->
      <section class="cp-admin-panel cp-group-detail-overview" aria-labelledby="nom-groupe">

        <div class="cp-group-detail-identity">
          <i class="bi bi-people-fill" aria-hidden="true"></i>

          <div>
            <h2 id="nom-groupe"><?= htmlspecialchars($activite['nom'] . ' — ' . $groupe['nom']) ?></h2>

            <div class="cp-group-detail-meta">
              <span class="cp-group-detail-badge"><?= htmlspecialchars($activite['nom']) ?></span>
              <span><?= count($membres) ?> membre<?= count($membres) > 1 ? 's' : '' ?></span>
            </div>
          </div>
        </div>

        <a href="modifier-groupe.php?id=<?= (int) $groupe['id_groupe'] ?>" class="cp-group-detail-edit">
          <i class="bi bi-pencil" aria-hidden="true"></i>
          Modifier le groupe
        </a>

      </section>

      <!-- MEMBRES -->
      <section class="cp-admin-panel" aria-labelledby="titre-membres">

        <div class="cp-group-detail-section-heading">
          <h2 id="titre-membres">Membres du groupe</h2>
          <p>Les membres actuellement affectés à ce groupe.</p>
        </div>

        <div class="table-responsive">
          <table class="table cp-admin-table cp-group-detail-table">

            <caption class="visually-hidden">Liste des membres du groupe <?= htmlspecialchars($activite['nom'] . ' — ' . $groupe['nom']) ?>.</caption>

            <thead>
              <tr>
                <th scope="col">Nom</th>
                <th scope="col">Prénom</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Téléphone</th>
              </tr>
            </thead>

            <tbody>
              <?php if (empty($membres)): ?>
                <tr>
                  <td colspan="4">Aucun membre n’est actuellement affecté à ce groupe.</td>
                </tr>
              <?php endif; ?>

              <?php foreach ($membres as $membre): ?>
                <tr>
                  <td><?= htmlspecialchars($membre['nom']) ?></td>
                  <td><?= htmlspecialchars($membre['prenom']) ?></td>
                  <td><?= htmlspecialchars($membre['email']) ?></td>
                  <td><?= htmlspecialchars($membre['telephone']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>

          </table>
        </div>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
