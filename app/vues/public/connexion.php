<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/ConnexionControleur.php';

$controleur = new ConnexionControleur();
$donnees = $controleur->afficher();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Connexion — Club Pulse</title>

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

<body class="cp-login-page">

  <main class="cp-login-layout">
    <div class="container">

      <!-- LOGO -->
      <div class="cp-login-brand-wrap">
        <a href="accueil.php" class="cp-login-brand" aria-label="Club Pulse — Accueil">
          <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <circle cx="30" cy="8" r="4" fill="currentColor"/>
            <path
              d="M11 17L21 13L30 18L39 15M24 15L19 27L29 31L24 42M19 27L12 35L5 38"
              stroke="currentColor"
              stroke-width="5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>

          <span>CLUB PULSE</span>
        </a>
      </div>

      <!-- CARTE DE CONNEXION -->
      <div class="cp-login-card">

        <!-- PHOTO -->
        <div class="cp-login-visual">
          <img
            src="../../assets/images/hero-club.png"
            alt="Des membres de Club Pulse réunis sur un terrain de sport"
            width="720"
            height="480"
          >

          <div class="cp-login-caption">
            <h2>Le sport, ensemble.</h2>
            <p>Retrouvez votre équipe et gardez le rythme.</p>
          </div>
        </div>

        <!-- FORMULAIRE -->
        <section class="cp-login-content" aria-labelledby="titre-connexion">
          <p class="cp-login-eyebrow">Heureux de vous revoir</p>

          <h1 id="titre-connexion">Connexion</h1>

          <p class="cp-login-intro">Accédez à votre espace Club Pulse.</p>

          <?php if (!empty($donnees['erreurs']['general'])): ?>
            <p class="cp-login-message" role="status">
              <?= htmlspecialchars($donnees['erreurs']['general']) ?>
            </p>
          <?php endif; ?>

          <form method="post" action="connexion.php" novalidate>

            <!-- EMAIL -->
            <div class="cp-login-field">
              <label for="email" class="form-label">Adresse e-mail</label>

              <input
                type="email"
                class="form-control<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
                id="email"
                name="email"
                placeholder="vous@exemple.fr"
                autocomplete="username"
                value="<?= htmlspecialchars($donnees['email']) ?>"
              >
              <?php if (isset($donnees['erreurs']['email'])): ?>
                <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
              <?php endif; ?>
            </div>

            <!-- MOT DE PASSE -->
            <div class="cp-login-field">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>

              <div class="cp-login-password">
                <input
                  type="password"
                  class="form-control<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                  id="mot_de_passe"
                  name="mot_de_passe"
                  placeholder="Votre mot de passe"
                  autocomplete="current-password"
                >

                <button
                  type="button"
                  class="cp-login-eye"
                  id="afficherMotDePasse"
                  aria-label="Afficher le mot de passe"
                  aria-controls="mot_de_passe"
                  aria-pressed="false"
                >
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                  </svg>
                </button>
              </div>
              <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
              <?php endif; ?>
            </div>

            <!-- CONNEXION -->
            <button type="submit" class="cp-login-submit">
              Se connecter
              <span aria-hidden="true">→</span>
            </button>

            <p class="cp-login-membership">
              Pas encore membre ?
              <a href="adhesion.php">Demander une adhésion</a>
            </p>

          </form>
        </section>

      </div>

      <!-- RETOUR -->
      <div class="cp-login-back">
        <a href="accueil.php">
          <span aria-hidden="true">←</span>
          Retour à l’accueil
        </a>
      </div>

    </div>
  </main>

  <script>
    const champMotDePasse = document.getElementById("mot_de_passe");
    const boutonAffichage = document.getElementById("afficherMotDePasse");

    boutonAffichage.addEventListener("click", function () {
      const afficher = champMotDePasse.type === "password";

      champMotDePasse.type = afficher ? "text" : "password";

      boutonAffichage.setAttribute("aria-pressed", String(afficher));

      boutonAffichage.setAttribute(
        "aria-label",
        afficher ? "Masquer le mot de passe" : "Afficher le mot de passe"
      );
    });
  </script>

</body>
</html>
