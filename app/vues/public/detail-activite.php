<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/DetailActiviteControleur.php';

$controleur = new DetailActiviteControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'activites';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= $donnees !== null ? htmlspecialchars($donnees['activite']['nom']) . ' — ' : '' ?>Club Pulse</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  >

  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="activities-page activity-detail-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <?php if ($donnees === null): ?>

      <section class="cp-activities-intro">
        <div class="container">
          <h1 class="cp-page-title">Activité introuvable</h1>
          <p class="cp-intro-text">
            Cette activité n’existe pas ou plus.
            <a href="activites.php">Retour aux activités</a>.
          </p>
        </div>
      </section>

    <?php else: ?>

      <?php $activite = $donnees['activite']; ?>

      <!-- FIL D’ARIANE -->
      <div class="cp-detail-breadcrumb">
        <div class="container">
          <nav aria-label="Fil d’Ariane">
            <ol class="cp-breadcrumb">
              <li><a href="accueil.php">Accueil</a></li>
              <li><a href="activites.php">Activités</a></li>
              <li aria-current="page"><?= htmlspecialchars($activite['nom']) ?></li>
            </ol>
          </nav>
        </div>
      </div>

      <!-- PRÉSENTATION DE L’ACTIVITÉ -->
      <section class="cp-detail-hero" aria-labelledby="titre-activite">
        <div class="container">
          <div class="row align-items-center g-4 g-xl-5">

            <div class="col-lg-6">
              <div class="cp-detail-photo">
                <img
                  src="../../assets/images/<?= htmlspecialchars($activite['image']) ?>"
                  alt="Présentation de l’activité <?= htmlspecialchars($activite['nom']) ?>"
                  width="720"
                  height="480"
                >
              </div>
            </div>

            <div class="col-lg-6">
              <div class="cp-detail-summary">

                <p class="cp-eyebrow">Bougez à votre rythme</p>

                <h1 id="titre-activite" class="cp-detail-title">
                  <?= htmlspecialchars($activite['nom']) ?>
                </h1>

                <span class="cp-orange-line" aria-hidden="true"></span>

                <p><?= nl2br(htmlspecialchars($activite['description'])) ?></p>

                <a
                  href="adhesion.php?activite=<?= (int) $activite['id_activite'] ?>"
                  class="cp-button cp-button-orange"
                >
                  Demander une adhésion
                  <span aria-hidden="true">→</span>
                </a>

              </div>
            </div>

          </div>
        </div>
      </section>

      <!-- GROUPES -->
      <section class="cp-detail-groups" aria-labelledby="titre-groupes">
        <div class="container">

          <h2 id="titre-groupes" class="cp-detail-section-title">
            Les groupes de <?= htmlspecialchars(mb_strtolower($activite['nom'])) ?>
          </h2>

          <span class="cp-orange-line" aria-hidden="true"></span>

          <p class="cp-detail-section-intro">
            Découvrez les groupes proposés pour cette activité.
          </p>

          <div class="row g-3 g-lg-4">

            <?php foreach ($donnees['groupes'] as $groupe): ?>
              <div class="col-md-6">
                <article class="cp-group-card">

                  <div class="cp-group-icon" aria-hidden="true">
                    <svg viewBox="0 0 64 48" fill="currentColor">
                      <circle cx="32" cy="10" r="8"/>
                      <circle cx="12" cy="16" r="6"/>
                      <circle cx="52" cy="16" r="6"/>
                      <path d="M18 44V33a14 14 0 0 1 28 0v11H18Z"/>
                      <path d="M2 44V34a10 10 0 0 1 15-9 19 19 0 0 0-3 10v9H2Z"/>
                      <path d="M50 44v-9a19 19 0 0 0-3-10 10 10 0 0 1 15 9v10H50Z"/>
                    </svg>
                  </div>

                  <div class="cp-group-content">
                    <h3><?= htmlspecialchars($groupe['nom']) ?></h3>
                    <p>Activité : <?= htmlspecialchars($activite['nom']) ?></p>
                  </div>

                </article>
              </div>
            <?php endforeach; ?>

          </div>

          <!-- INFORMATION -->
          <div class="cp-group-notice">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              aria-hidden="true"
            >
              <circle cx="12" cy="12" r="9"/>
              <path d="M12 11v6"/>
              <circle cx="12" cy="7.5" r="1" fill="currentColor" stroke="none"/>
            </svg>

            <p>
              L’affectation à un groupe est confirmée par l’administration
              après acceptation de votre demande.
            </p>
          </div>

        </div>
      </section>

      <!-- ADHÉSION -->
      <section class="cp-detail-join">
        <div class="container">

          <div class="cp-join-banner">
            <div>
              <h2>Envie de nous rejoindre ?</h2>

              <p>
                Envoyez votre demande d’adhésion pour pratiquer
                <?= htmlspecialchars(mb_strtolower($activite['nom'])) ?> avec Club Pulse.
              </p>
            </div>

            <a
              href="adhesion.php?activite=<?= (int) $activite['id_activite'] ?>"
              class="cp-button cp-button-orange"
            >
              Rejoindre le club
              <span aria-hidden="true">→</span>
            </a>
          </div>

        </div>
      </section>

    <?php endif; ?>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <!-- Menu mobile Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
