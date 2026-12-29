<?php
/*
 * Barre latérale partagée par toutes les pages de l'espace administrateur.
 * Variable attendue avant l'inclusion :
 * - $pageActuelle : 'tableau-de-bord', 'activites', 'groupes',
 *   'demandes-adhesion', 'membres', 'entrainements', 'cotisations'
 *   ou 'annonces'
 */
?>
<aside class="cp-admin-sidebar">

  <div class="cp-admin-brand-wrap">
    <a href="tableau-de-bord.php" class="cp-admin-brand" aria-label="Club Pulse — Tableau de bord administrateur">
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

    <p>Espace administrateur</p>
  </div>

  <nav class="cp-admin-navigation" aria-label="Navigation administrateur">

    <a
      href="tableau-de-bord.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'tableau-de-bord' ? ' active' : '' ?>"
      <?= $pageActuelle === 'tableau-de-bord' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-house-door" aria-hidden="true"></i>
      <span>Tableau de bord</span>
    </a>

    <a
      href="activites.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'activites' ? ' active' : '' ?>"
      <?= $pageActuelle === 'activites' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-grid" aria-hidden="true"></i>
      <span>Activités</span>
    </a>

    <a
      href="groupes.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'groupes' ? ' active' : '' ?>"
      <?= $pageActuelle === 'groupes' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-people" aria-hidden="true"></i>
      <span>Groupes</span>
    </a>

    <a
      href="demandes-adhesion.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'demandes-adhesion' ? ' active' : '' ?>"
      <?= $pageActuelle === 'demandes-adhesion' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-clipboard" aria-hidden="true"></i>
      <span>Demandes d&rsquo;adhésion</span>
    </a>

    <a
      href="membres.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'membres' ? ' active' : '' ?>"
      <?= $pageActuelle === 'membres' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-person" aria-hidden="true"></i>
      <span>Membres</span>
    </a>

    <a
      href="entrainements.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'entrainements' ? ' active' : '' ?>"
      <?= $pageActuelle === 'entrainements' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-calendar-event" aria-hidden="true"></i>
      <span>Entraînements</span>
    </a>

    <a
      href="cotisations.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'cotisations' ? ' active' : '' ?>"
      <?= $pageActuelle === 'cotisations' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-wallet2" aria-hidden="true"></i>
      <span>Cotisations</span>
    </a>

    <a
      href="annonces.php"
      class="cp-admin-nav-link<?= $pageActuelle === 'annonces' ? ' active' : '' ?>"
      <?= $pageActuelle === 'annonces' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-megaphone" aria-hidden="true"></i>
      <span>Annonces</span>
    </a>

  </nav>

  <div class="cp-admin-sidebar-bottom">
    <a href="../public/accueil.php" class="cp-admin-nav-link">
      <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
      <span>Retour au site</span>
    </a>

    <a href="../public/deconnexion.php" class="cp-admin-nav-link">
      <i class="bi bi-power" aria-hidden="true"></i>
      <span>Déconnexion</span>
    </a>
  </div>

</aside>
