<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/MonGroupeControleur.php';

$controleur = new MonGroupeControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'mon-groupe';
$titrePage = 'Mon groupe';
$sousTitrePage = 'Retrouvez votre groupe et l’activité que vous pratiquez.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon groupe — Club Pulse</title>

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

    <main class="cp-group-page">

      <!-- INFORMATIONS DU GROUPE -->
      <section class="cp-member-panel cp-group-overview" aria-labelledby="titre-groupe">

        <div class="cp-group-overview-top">

          <div class="cp-group-symbol" aria-hidden="true">
            <i class="bi bi-people-fill"></i>
          </div>

          <div class="cp-group-heading">
            <p>Votre groupe</p>
            <h2 id="titre-groupe"><?= htmlspecialchars($donnees['groupe']['nom']) ?></h2>
          </div>

          <span class="cp-group-activity-badge">
            <?= htmlspecialchars($donnees['activite']['nom']) ?>
          </span>

        </div>

        <p class="cp-group-overview-note">
          Vous êtes inscrit dans ce groupe. Votre affectation
          est gérée par l’administration du club.
        </p>

      </section>

      <!-- ACTIVITÉ ASSOCIÉE -->
      <section class="cp-member-panel cp-group-activity" aria-labelledby="titre-activite">

        <div class="cp-group-activity-photo">
          <img
            src="../../assets/images/<?= htmlspecialchars($donnees['activite']['image']) ?>"
            alt=""
            width="720"
            height="480"
          >
        </div>

        <div class="cp-group-activity-content">

          <p class="cp-group-eyebrow">Votre activité</p>

          <h2 id="titre-activite"><?= htmlspecialchars($donnees['activite']['nom']) ?></h2>

          <span class="cp-group-accent" aria-hidden="true"></span>

          <p><?= nl2br(htmlspecialchars($donnees['activite']['description'])) ?></p>

        </div>

      </section>

      <!-- ACCÈS AU PLANNING -->
      <section class="cp-member-panel cp-group-planning" aria-labelledby="titre-planning">

        <div class="cp-group-planning-info">

          <div class="cp-group-planning-icon" aria-hidden="true">
            <i class="bi bi-calendar-event"></i>
          </div>

          <div>
            <h2 id="titre-planning">Le planning de votre groupe</h2>

            <p>
              Consultez les dates, les horaires, les lieux
              et les encadrants de vos séances.
            </p>
          </div>

        </div>

        <a href="mes-entrainements.php" class="cp-group-planning-button">
          Voir mes entraînements
          <span aria-hidden="true">→</span>
        </a>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

</body>
</html>
