<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/ActivitesControleur.php';

$controleur = new ActivitesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'activites';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Nos activités — Club Pulse</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  >

  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="activities-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- INTRODUCTION -->
    <section class="cp-activities-intro">
      <div class="container">

        <nav aria-label="Fil d’Ariane">
          <ol class="cp-breadcrumb">
            <li>
              <a href="accueil.php">Accueil</a>
            </li>
            <li aria-current="page">Nos activités</li>
          </ol>
        </nav>

        <p class="cp-eyebrow">Nos disciplines</p>

        <h1 class="cp-page-title">À chacun son sport.</h1>

        <p class="cp-intro-text">
          Bougez, progressez et partagez de bons moments avec Club Pulse.
        </p>

      </div>
    </section>

    <!-- LISTE DES ACTIVITÉS -->
    <section class="cp-activities-section" aria-label="Les activités du club">
      <div class="container">

        <div class="cp-activity-list">

          <?php foreach ($donnees['activites'] as $activite): ?>
            <article class="cp-activity-card">
              <div class="cp-activity-photo">
                <img
                  src="../../assets/images/<?= htmlspecialchars($activite['image']) ?>"
                  alt="Présentation de l’activité <?= htmlspecialchars($activite['nom']) ?>"
                  width="720"
                  height="480"
                  loading="lazy"
                >
              </div>

              <div class="cp-activity-content">
                <h2><?= htmlspecialchars($activite['nom']) ?></h2>

                <span class="cp-orange-line" aria-hidden="true"></span>

                <p><?= nl2br(htmlspecialchars($activite['description'])) ?></p>

                <a
                  href="detail-activite.php?id=<?= (int) $activite['id_activite'] ?>"
                  class="cp-button cp-button-outline"
                >
                  Découvrir <?= htmlspecialchars(mb_strtolower($activite['nom'])) ?>
                  <span aria-hidden="true">→</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>

        </div>

      </div>
    </section>

    <!-- INVITATION À REJOINDRE LE CLUB -->
    <section class="cp-activities-join">
      <div class="container">

        <div class="cp-join-banner">
          <div>
            <h2>Prêt à rejoindre le mouvement ?</h2>

            <p>
              Choisissez votre activité et envoyez votre demande d’adhésion.
            </p>
          </div>

          <a href="adhesion.php" class="cp-button cp-button-orange">
            Rejoindre le club
            <span aria-hidden="true">→</span>
          </a>
        </div>

      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <!-- Bootstrap : ouverture du menu sur mobile -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
