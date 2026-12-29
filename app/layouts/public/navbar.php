<?php
/*
 * Navigation partagée par les pages publiques internes (activités,
 * annonces, adhésion...). La page d'accueil a sa propre navigation.
 * Variable attendue avant l'inclusion :
 * - $pageActuelle : 'activites', 'annonces' ou 'adhesion'
 */
?>
<header class="cp-header">
  <nav class="navbar navbar-expand-lg cp-navbar" aria-label="Navigation principale">
    <div class="container">

      <a class="cp-brand" href="accueil.php" aria-label="Club Pulse — Accueil">
        <svg class="cp-brand-icon" viewBox="0 0 48 48" fill="none" aria-hidden="true">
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

      <button
        class="navbar-toggler cp-menu-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navigationPublique"
        aria-controls="navigationPublique"
        aria-expanded="false"
        aria-label="Afficher le menu"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navigationPublique">

        <ul class="navbar-nav mx-auto cp-nav-links">
          <li class="nav-item">
            <a class="nav-link" href="accueil.php">Accueil</a>
          </li>

          <li class="nav-item">
            <a
              class="nav-link<?= $pageActuelle === 'activites' ? ' active' : '' ?>"
              href="activites.php"
              <?= $pageActuelle === 'activites' ? 'aria-current="page"' : '' ?>
            >
              Activités
            </a>
          </li>

          <li class="nav-item">
            <a
              class="nav-link<?= $pageActuelle === 'annonces' ? ' active' : '' ?>"
              href="annonces.php"
              <?= $pageActuelle === 'annonces' ? 'aria-current="page"' : '' ?>
            >
              Annonces
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="accueil.php#a-propos">À propos</a>
          </li>
        </ul>

        <div class="cp-nav-actions">
          <a href="connexion.php" class="cp-button cp-button-outline">
            Connexion
          </a>

          <a
            href="adhesion.php"
            class="cp-button cp-button-orange"
            <?= $pageActuelle === 'adhesion' ? 'aria-current="page"' : '' ?>
          >
            Rejoindre le club
          </a>
        </div>

      </div>
    </div>
  </nav>
</header>
