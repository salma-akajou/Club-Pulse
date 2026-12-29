<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/StatutDemandeControleur.php';

$controleur = new StatutDemandeControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: connexion.php');
    exit;
}

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateFr(string $dateHeure, array $mois): string
{
    $horodatage = strtotime($dateHeure);

    return (int) date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}

$demande = $donnees['demande'];
$activite = $donnees['activite'];

$pageActuelle = '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Statut de ma demande — Club Pulse</title>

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

  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="activities-page adhesion-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- FIL D’ARIANE -->
    <div class="cp-adhesion-breadcrumb">
      <div class="container">
        <nav aria-label="Fil d’Ariane">
          <ol class="cp-breadcrumb">
            <li><a href="accueil.php">Accueil</a></li>
            <li aria-current="page">Statut de ma demande</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- INTRODUCTION -->
    <section class="cp-adhesion-intro" aria-labelledby="titre-page">
      <div class="container">

        <p class="cp-eyebrow">Votre demande d’adhésion</p>

        <h1 id="titre-page" class="cp-page-title">
          Bonjour <?= htmlspecialchars($demande['prenom']) ?>.
        </h1>

        <p class="cp-intro-text">
          Voici l’état de votre demande pour l’activité
          <strong><?= htmlspecialchars($activite['nom']) ?></strong>,
          envoyée le <?= formaterDateFr($demande['date_demande'], $mois) ?>.
        </p>

      </div>
    </section>

    <!-- STATUT -->
    <section class="cp-adhesion-section" aria-label="Statut de la demande">
      <div class="container">
        <div class="row g-4 justify-content-center">

          <div class="col-lg-7">
            <div class="cp-adhesion-card cp-status-card">

              <?php if ($demande['statut'] === 'en attente'): ?>

                <span class="cp-status-badge cp-status-badge-attente">En attente</span>

                <h2>Votre demande est en cours d’étude</h2>

                <p class="cp-status-text">
                  L’administration du club va étudier votre demande dans
                  les meilleurs délais. Vous serez informé(e) par e-mail
                  dès qu’une décision aura été prise.
                </p>

              <?php else: ?>

                <span class="cp-status-badge cp-status-badge-refusee">Refusée</span>

                <h2>Votre demande n’a pas été retenue</h2>

                <p class="cp-status-text">
                  Votre demande a été refusée le
                  <strong><?= formaterDateFr($demande['date_traitement'], $mois) ?></strong>.
                </p>

                <div class="cp-status-motif">
                  <strong>Motif indiqué par l’administration</strong>
                  <p><?= nl2br(htmlspecialchars($demande['motif_refus'])) ?></p>
                </div>

                <a href="adhesion.php" class="cp-button cp-button-orange">
                  Envoyer une nouvelle demande
                  <span aria-hidden="true">→</span>
                </a>

              <?php endif; ?>

            </div>

            <div class="cp-status-retour">
              <a href="deconnexion.php" class="cp-button cp-button-outline">
                <span aria-hidden="true">←</span>
                Revenir à la page de connexion
              </a>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
