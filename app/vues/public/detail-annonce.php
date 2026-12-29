<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/DetailAnnonceControleur.php';

$controleur = new DetailAnnonceControleur();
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

  <title><?= $donnees !== null ? htmlspecialchars($donnees['annonce']['titre']) . ' — ' : '' ?>Club Pulse</title>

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

<body class="activities-page news-detail-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <?php if ($donnees === null): ?>

      <section class="cp-announcements-intro">
        <div class="container">
          <h1 class="cp-page-title">Annonce introuvable</h1>
          <p class="cp-intro-text">
            Cette annonce n’existe pas ou plus.
            <a href="annonces.php">Retour aux annonces</a>.
          </p>
        </div>
      </section>

    <?php else: ?>

      <?php $annonce = $donnees['annonce']; ?>

      <!-- FIL D’ARIANE -->
      <div class="cp-news-breadcrumb">
        <div class="container">
          <nav aria-label="Fil d’Ariane">
            <ol class="cp-breadcrumb">
              <li><a href="accueil.php">Accueil</a></li>
              <li><a href="annonces.php">Annonces</a></li>
              <li aria-current="page"><?= htmlspecialchars($annonce['titre']) ?></li>
            </ol>
          </nav>
        </div>
      </div>

      <!-- ANNONCE -->
      <div class="container">
        <article class="cp-news-article" aria-labelledby="titre-annonce">

          <a href="annonces.php" class="cp-news-return">
            <span aria-hidden="true">←</span>
            Retour aux annonces
          </a>

          <header class="cp-news-article-header">

            <p class="cp-eyebrow">La vie du club</p>

            <h1 id="titre-annonce"><?= htmlspecialchars($annonce['titre']) ?></h1>

            <div class="cp-news-article-date">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M7 2v6M17 2v6M3 11h18"/>
              </svg>

              <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                <?= formaterDateFr($annonce['date_publication'], $mois) ?>
              </time>
            </div>

          </header>

          <!-- PHOTO -->
          <div class="cp-news-article-photo">
            <img
              src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
              alt="Illustration de l’annonce « <?= htmlspecialchars($annonce['titre']) ?> »"
              width="1200"
              height="600"
            >
          </div>

          <!-- CONTENU COMPLET -->
          <div class="cp-news-article-body">
            <?php
            $paragraphes = preg_split('/\n\s*\n/', trim($annonce['contenu']));

            foreach ($paragraphes as $index => $paragraphe):
                $paragraphe = trim($paragraphe);

                if ($paragraphe === '') {
                    continue;
                }

                if (str_starts_with($paragraphe, '## ')):
            ?>
              <h2><?= htmlspecialchars(substr($paragraphe, 3)) ?></h2>
            <?php else: ?>
              <p class="<?= $index === 0 ? 'cp-news-lead' : '' ?>">
                <?= nl2br(htmlspecialchars($paragraphe)) ?>
              </p>
            <?php
                endif;
            endforeach;
            ?>
          </div>

          <!-- RETOUR À LA LISTE -->
          <div class="cp-news-article-bottom">
            <a href="annonces.php" class="cp-news-return">
              <span aria-hidden="true">←</span>
              Toutes les annonces
            </a>
          </div>

        </article>
      </div>

    <?php endif; ?>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <!-- Menu mobile -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
