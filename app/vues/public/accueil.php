<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/AccueilControleur.php';

$controleur = new AccueilControleur();
$donnees = $controleur->afficher();

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateFr(string $dateHeure, array $mois): string
{
    $horodatage = strtotime($dateHeure);

    return (int) date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Club Pulse — Le sport, ensemble</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Inter:wght@400;500;600;700;800&display=swap"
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

<body>

  <!-- NAVIGATION -->
  <header class="site-header">
    <nav class="navbar navbar-expand-lg">
      <div class="container">

        <a href="accueil.php" class="brand" aria-label="Club Pulse — Accueil">

          <svg class="brand-icon" viewBox="0 0 64 64" fill="none" aria-hidden="true">
            <circle cx="43" cy="10" r="6" fill="currentColor"/>
            <path
              d="M13 23L27 18L39 25L51 21
                 M37 25L28 38L14 49L5 52
                 M28 38L41 42L35 54
                 M28 19L23 29"
              stroke="currentColor"
              stroke-width="6"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>

          <span>CLUB PULSE</span>
        </a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navigation"
          aria-controls="navigation"
          aria-expanded="false"
          aria-label="Afficher le menu"
        >
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <div class="collapse navbar-collapse" id="navigation">

          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a href="accueil.php" class="nav-link active" aria-current="page">
                Accueil
              </a>
            </li>

            <li class="nav-item">
              <a href="activites.php" class="nav-link">Activités</a>
            </li>

            <li class="nav-item">
              <a href="annonces.php" class="nav-link">Annonces</a>
            </li>

            <li class="nav-item">
              <a href="accueil.php#a-propos" class="nav-link">À propos</a>
            </li>
          </ul>

          <div class="navigation-actions">
            <a href="connexion.php" class="navigation-connexion">
              Connexion
            </a>

            <a href="adhesion.php" class="btn-pulse">
              Rejoindre le club
            </a>
          </div>

        </div>

      </div>
    </nav>
  </header>

  <main>

    <!-- HERO -->
    <section class="hero">
      <div class="container">
        <div class="row align-items-center g-5">

          <div class="col-lg-5">
            <p class="eyebrow">Le sport, ensemble</p>

            <h1>
              Trouvez votre rythme.
              <span>Rejoignez le mouvement.</span>
            </h1>

            <p class="hero-description">
              Des activités pour progresser, un groupe pour vous motiver
              et un club pour partager votre énergie.
            </p>

            <div class="hero-actions">
              <a href="activites.php" class="btn-pulse">
                Découvrir les activités
              </a>

              <a href="adhesion.php" class="btn-pulse-outline">
                Rejoindre le club
              </a>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="hero-photo-wrap">
              <img
                src="../../assets/images/hero-club.png"
                alt="Des membres du club partagent un moment convivial après un entraînement."
                class="hero-photo"
                fetchpriority="high"
              >
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ACTIVITÉS -->
    <section class="section-space" aria-labelledby="activites-titre">
      <div class="container">

        <div class="section-heading">
          <div>
            <h2 id="activites-titre">À chacun son énergie</h2>

            <p>
              Des activités variées pour tous les profils,
              dans une ambiance motivante et bienveillante.
            </p>
          </div>

          <a href="activites.php" class="text-link">
            Toutes les activités
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-4">

          <?php foreach ($donnees['activites'] as $activite): ?>
            <?php
            $apercu = mb_substr($activite['description'], 0, 90);
            $apercu = mb_strlen($activite['description']) > 90 ? $apercu . '…' : $apercu;
            ?>
            <div class="col-md-4">
              <article class="activity-card">

                <a
                  href="detail-activite.php?id=<?= (int) $activite['id_activite'] ?>"
                  class="activity-photo-link"
                  aria-label="Découvrir <?= htmlspecialchars($activite['nom']) ?>"
                >
                  <img
                    src="../../assets/images/<?= htmlspecialchars($activite['image']) ?>"
                    alt="Présentation de l’activité <?= htmlspecialchars($activite['nom']) ?>"
                    loading="lazy"
                  >
                </a>

                <div class="activity-content">
                  <div>
                    <h3>
                      <a href="detail-activite.php?id=<?= (int) $activite['id_activite'] ?>">
                        <?= htmlspecialchars($activite['nom']) ?>
                      </a>
                    </h3>

                    <p><?= htmlspecialchars($apercu) ?></p>
                  </div>

                  <a
                    href="detail-activite.php?id=<?= (int) $activite['id_activite'] ?>"
                    class="activity-arrow"
                    aria-label="Découvrir <?= htmlspecialchars($activite['nom']) ?>"
                  >
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>

              </article>
            </div>
          <?php endforeach; ?>

        </div>

      </div>
    </section>

    <!-- À PROPOS -->
    <section id="a-propos" class="about-section" aria-labelledby="club-titre">
      <div class="container">
        <div class="row align-items-center g-5">

          <div class="col-lg-6">
            <img
              src="../../assets/images/esprit-club.png"
              alt="Un entraîneur accompagne les membres pendant une séance."
              class="about-photo"
              loading="lazy"
            >
          </div>

          <div class="col-lg-6">
            <p class="eyebrow">L’esprit Club Pulse</p>

            <h2 id="club-titre">Plus qu’un club, une équipe.</h2>

            <p class="about-description">
              Nous croyons au plaisir de bouger ensemble.
              Débutant ou sportif régulier, trouvez votre place
              dans un groupe et progressez à votre rythme.
            </p>

            <ul class="club-values">
              <li>
                <i class="bi bi-check-lg" aria-hidden="true"></i>
                Convivialité
              </li>

              <li>
                <i class="bi bi-check-lg" aria-hidden="true"></i>
                Progression
              </li>

              <li>
                <i class="bi bi-check-lg" aria-hidden="true"></i>
                Esprit d’équipe
              </li>
            </ul>
          </div>

        </div>
      </div>
    </section>

    <!-- COMMENT ADHÉRER -->
    <section class="steps-section" aria-labelledby="adhesion-titre">
      <div class="container">

        <h2 id="adhesion-titre">Votre aventure commence ici</h2>

        <div class="row g-4 steps-row">

          <div class="col-md-4">
            <article class="step">

              <div class="step-top">
                <span class="step-number">01</span>
                <i class="bi bi-person-walking" aria-hidden="true"></i>
              </div>

              <h3>Choisissez votre activité</h3>

              <p>
                Découvrez nos activités et trouvez celle qui correspond
                à vos envies et à votre niveau.
              </p>

            </article>
          </div>

          <div class="col-md-4">
            <article class="step">

              <div class="step-top">
                <span class="step-number">02</span>
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
              </div>

              <h3>Envoyez votre demande</h3>

              <p>
                Remplissez une demande d’adhésion en ligne.
                Elle sera étudiée par notre équipe avant
                la création de votre compte membre.
              </p>

            </article>
          </div>

          <div class="col-md-4">
            <article class="step">

              <div class="step-top">
                <span class="step-number">03</span>
                <i class="bi bi-people" aria-hidden="true"></i>
              </div>

              <h3>Rejoignez votre groupe</h3>

              <p>
                Une fois votre demande acceptée et votre compte créé,
                accédez à votre espace membre et retrouvez votre groupe.
              </p>

            </article>
          </div>

        </div>

      </div>
    </section>

    <!-- ANNONCES PUBLIQUES -->
    <section class="section-space" aria-labelledby="annonces-titre">
      <div class="container">

        <div class="section-heading">
          <h2 id="annonces-titre">La vie du club</h2>

          <a href="annonces.php" class="text-link">
            Toutes les annonces
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <div class="row g-4">

          <?php foreach ($donnees['annonces'] as $annonce): ?>
            <?php
            $extrait = mb_substr($annonce['contenu'], 0, 140);
            $extrait = mb_strlen($annonce['contenu']) > 140 ? $extrait . '…' : $extrait;
            ?>
            <div class="col-md-6">
              <article class="news-card">

                <a
                  href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                  aria-label="Lire : <?= htmlspecialchars($annonce['titre']) ?>"
                >
                  <img
                    src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
                    alt="Illustration de l’annonce « <?= htmlspecialchars($annonce['titre']) ?> »"
                    class="news-photo"
                    loading="lazy"
                  >
                </a>

                <div class="news-content">
                  <h3>
                    <a href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>">
                      <?= htmlspecialchars($annonce['titre']) ?>
                    </a>
                  </h3>

                  <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                    <?= formaterDateFr($annonce['date_publication'], $mois) ?>
                  </time>

                  <p><?= htmlspecialchars($extrait) ?></p>

                  <a href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>" class="text-link">
                    Lire l’annonce
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>

              </article>
            </div>
          <?php endforeach; ?>

        </div>

      </div>
    </section>

    <!-- INVITATION À REJOINDRE LE CLUB -->
    <section class="join-section" aria-labelledby="rejoindre-titre">
      <div class="container">

        <div class="join-banner">

          <div class="join-content">
            <h2 id="rejoindre-titre">
              Prêt à faire partie de l’équipe ?
            </h2>

            <p>
              Rejoignez Club Pulse et vivez le sport dans une ambiance
              conviviale, motivante et accessible à tous.
            </p>

            <a href="adhesion.php" class="btn-pulse">
              Envoyer ma demande
            </a>
          </div>

          <img
            src="../../assets/images/rejoindre-club.png"
            alt="Les membres d’une équipe partagent un geste d’encouragement."
            class="join-photo"
            loading="lazy"
          >

        </div>

      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">

      <div class="row g-4 footer-main">

        <div class="col-lg-4">
          <a href="accueil.php" class="brand footer-brand">

            <svg class="brand-icon" viewBox="0 0 64 64" fill="none" aria-hidden="true">
              <circle cx="43" cy="10" r="6" fill="currentColor"/>
              <path
                d="M13 23L27 18L39 25L51 21
                   M37 25L28 38L14 49L5 52
                   M28 38L41 42L35 54
                   M28 19L23 29"
                stroke="currentColor"
                stroke-width="6"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>

            <span>CLUB PULSE</span>
          </a>

          <p class="footer-tagline">
            Votre énergie. Notre esprit d’équipe.
          </p>
        </div>

        <div class="col-6 col-md-4 col-lg-3 footer-column">
          <h2>Explorer</h2>

          <ul>
            <li><a href="accueil.php">Accueil</a></li>
            <li><a href="activites.php">Activités</a></li>
            <li><a href="annonces.php">Annonces</a></li>
            <li><a href="accueil.php#a-propos">À propos</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-4 col-lg-3 footer-column">
          <h2>Rejoindre le club</h2>

          <ul>
            <li><a href="adhesion.php">Demande d’adhésion</a></li>
            <li><a href="connexion.php">Connexion</a></li>
          </ul>
        </div>

        <div class="col-md-4 col-lg-2 footer-column">
          <h2>Club Pulse</h2>

          <p>
            Le sport se partage.<br>
            Chaque progrès compte.
          </p>
        </div>

      </div>

      <div class="footer-bottom">
        <p>© 2026 Club Pulse.</p>
      </div>

    </div>
  </footer>

  <!-- Ouverture du menu sur mobile -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
