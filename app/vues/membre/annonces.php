<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/AnnoncesControleur.php';

$controleur = new AnnoncesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'annonces';
$titrePage = 'Annonces';
$sousTitrePage = 'Annonces publiques et réservées aux membres.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Annonces — Club Pulse</title>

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

      <!-- LISTE DES ANNONCES -->
      <section aria-label="Liste des annonces">
        <div class="row g-4" id="listeAnnonces">

          <?php foreach ($donnees['annonces'] as $annonce): ?>
            <?php
            $premierParagraphe = preg_split('/\n\s*\n/', trim($annonce['contenu']))[0];
            $extrait = mb_strlen($premierParagraphe) > 120 ? mb_substr($premierParagraphe, 0, 120) . '…' : $premierParagraphe;
            ?>
            <div class="col-lg-6">
              <article class="cp-member-announcement-card">

                <a
                  href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                  class="cp-member-announcement-photo"
                  aria-label="Lire : <?= htmlspecialchars($annonce['titre']) ?>"
                >
                  <img
                    src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
                    alt=""
                    width="720"
                    height="480"
                  >
                </a>

                <div class="cp-member-announcement-content">

                  <div class="cp-member-announcement-meta">
                    <span class="cp-member-announcement-date">
                      <i class="bi bi-calendar4" aria-hidden="true"></i>
                      <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                        <?= date('d/m/Y', strtotime($annonce['date_publication'])) ?>
                      </time>
                    </span>

                    <span class="cp-member-badge <?= $annonce['visibilite'] === 'publique' ? 'cp-badge-public' : 'cp-badge-members' ?>">
                      <?= $annonce['visibilite'] === 'publique' ? 'Publique' : 'Membres' ?>
                    </span>
                  </div>

                  <h2>
                    <a href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>">
                      <?= htmlspecialchars($annonce['titre']) ?>
                    </a>
                  </h2>

                  <p><?= htmlspecialchars($extrait) ?></p>

                  <a
                    href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                    class="cp-member-text-link"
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
      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

</body>
</html>
