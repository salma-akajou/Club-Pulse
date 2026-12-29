<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/DetailAnnonceControleur.php';

$controleur = new DetailAnnonceControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: annonces.php');
    exit;
}

$annonce = $donnees['annonce'];
$utilisateur = $donnees['utilisateur'];

$pageActuelle = 'annonces';
$titrePage = $annonce['titre'];
$sousTitrePage = 'Lecture d’une annonce du club.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= htmlspecialchars($annonce['titre']) ?> — Club Pulse</title>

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

    <main>

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane" class="cp-news-breadcrumb">
        <ol class="cp-breadcrumb">
          <li><a href="annonces.php">Annonces</a></li>
          <li aria-current="page"><?= htmlspecialchars($annonce['titre']) ?></li>
        </ol>
      </nav>

      <!-- ANNONCE -->
      <article class="cp-member-panel cp-news-article" aria-labelledby="titre-annonce">

        <a href="annonces.php" class="cp-member-text-link cp-news-return">
          <span aria-hidden="true">←</span>
          Retour aux annonces
        </a>

        <header class="cp-news-article-header">

          <div class="cp-news-article-meta">
            <span class="cp-member-badge <?= $annonce['visibilite'] === 'publique' ? 'cp-badge-public' : 'cp-badge-members' ?>">
              <?= $annonce['visibilite'] === 'publique' ? 'Publique' : 'Membres' ?>
            </span>
          </div>

          <h1 id="titre-annonce"><?= htmlspecialchars($annonce['titre']) ?></h1>

          <div class="cp-news-article-date">
            <i class="bi bi-calendar4" aria-hidden="true"></i>

            <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
              <?= date('d/m/Y', strtotime($annonce['date_publication'])) ?>
            </time>
          </div>

        </header>

        <!-- PHOTO -->
        <div class="cp-news-article-photo">
          <img
            src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
            alt=""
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
          <a href="annonces.php" class="cp-member-text-link cp-news-return">
            <span aria-hidden="true">←</span>
            Toutes les annonces
          </a>
        </div>

      </article>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

</body>
</html>
