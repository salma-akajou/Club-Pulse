<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/AnnoncesControleur.php';

$controleur = new AnnoncesControleur();
$donnees = $controleur->afficher();

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateFr(string $dateHeure, array $mois): string
{
    $horodatage = strtotime($dateHeure);

    return (int) date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}

$pageActuelle = 'annonces';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Toutes les annonces — Club Pulse</title>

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

<body class="activities-page announcements-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- INTRODUCTION -->
    <section class="cp-announcements-intro" aria-labelledby="titre-page">
      <div class="container">

        <nav aria-label="Fil d’Ariane">
          <ol class="cp-breadcrumb">
            <li><a href="accueil.php">Accueil</a></li>
            <li aria-current="page">Annonces</li>
          </ol>
        </nav>

        <p class="cp-eyebrow">La vie du club</p>

        <h1 id="titre-page" class="cp-page-title">
          Les actualités Club Pulse
        </h1>

        <p class="cp-intro-text">
          Les nouvelles et les informations utiles
          pour suivre la vie du club.
        </p>

      </div>
    </section>

    <!-- ANNONCES PUBLIQUES -->
    <section class="cp-announcements-list" aria-label="Toutes les annonces publiques">
      <div class="container">
        <div class="row g-4">

          <?php foreach ($donnees['annonces'] as $annonce): ?>
            <?php
            $extrait = mb_substr($annonce['contenu'], 0, 120);
            $extrait = mb_strlen($annonce['contenu']) > 120 ? $extrait . '…' : $extrait;
            ?>
            <div class="col-md-6">
              <article class="cp-news-card">

                <a
                  class="cp-news-photo"
                  href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                  aria-label="Lire : <?= htmlspecialchars($annonce['titre']) ?>"
                >
                  <img
                    src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
                    alt="Illustration de l’annonce « <?= htmlspecialchars($annonce['titre']) ?> »"
                    width="720"
                    height="480"
                    loading="lazy"
                  >
                </a>

                <div class="cp-news-content">

                  <div class="cp-news-date">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                      <rect x="3" y="5" width="18" height="16" rx="2"/>
                      <path d="M7 2v6M17 2v6M3 11h18"/>
                    </svg>

                    <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                      <?= formaterDateFr($annonce['date_publication'], $mois) ?>
                    </time>
                  </div>

                  <h2>
                    <a href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>">
                      <?= htmlspecialchars($annonce['titre']) ?>
                    </a>
                  </h2>

                  <p><?= htmlspecialchars($extrait) ?></p>

                  <a
                    class="cp-news-link"
                    href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                    aria-label="Lire la suite : <?= htmlspecialchars($annonce['titre']) ?>"
                  >
                    Lire la suite
                    <span aria-hidden="true">→</span>
                  </a>

                </div>
              </article>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <!-- Menu mobile -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
