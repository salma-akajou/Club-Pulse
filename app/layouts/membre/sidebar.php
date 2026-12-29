<?php
/*
 * Barre latérale partagée par toutes les pages de l'espace membre.
 * Variable attendue avant l'inclusion :
 * - $pageActuelle : 'tableau-de-bord', 'mon-groupe', 'mes-entrainements',
 *   'mes-cotisations', 'annonces' ou 'mon-profil'
 */
?>
<aside class="cp-member-sidebar">

  <div class="cp-member-brand-wrap">
    <a href="tableau-de-bord.php" class="cp-member-brand" aria-label="Club Pulse — Tableau de bord">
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

    <p>Espace membre</p>
  </div>

  <nav class="cp-member-navigation" aria-label="Navigation membre">

    <a
      href="tableau-de-bord.php"
      class="cp-member-nav-link<?= $pageActuelle === 'tableau-de-bord' ? ' active' : '' ?>"
      <?= $pageActuelle === 'tableau-de-bord' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-house-door" aria-hidden="true"></i>
      <span>Tableau de bord</span>
    </a>

    <a
      href="mon-groupe.php"
      class="cp-member-nav-link<?= $pageActuelle === 'mon-groupe' ? ' active' : '' ?>"
      <?= $pageActuelle === 'mon-groupe' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-people" aria-hidden="true"></i>
      <span>Mon groupe</span>
    </a>

    <a
      href="mes-entrainements.php"
      class="cp-member-nav-link<?= $pageActuelle === 'mes-entrainements' ? ' active' : '' ?>"
      <?= $pageActuelle === 'mes-entrainements' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-calendar-event" aria-hidden="true"></i>
      <span>Mes entraînements</span>
    </a>

    <a
      href="mes-cotisations.php"
      class="cp-member-nav-link<?= $pageActuelle === 'mes-cotisations' ? ' active' : '' ?>"
      <?= $pageActuelle === 'mes-cotisations' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-wallet2" aria-hidden="true"></i>
      <span>Mes cotisations</span>
    </a>

    <a
      href="annonces.php"
      class="cp-member-nav-link<?= $pageActuelle === 'annonces' ? ' active' : '' ?>"
      <?= $pageActuelle === 'annonces' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-megaphone" aria-hidden="true"></i>
      <span>Annonces</span>
    </a>

    <a
      href="mon-profil.php"
      class="cp-member-nav-link<?= $pageActuelle === 'mon-profil' ? ' active' : '' ?>"
      <?= $pageActuelle === 'mon-profil' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-person" aria-hidden="true"></i>
      <span>Mon profil</span>
    </a>

  </nav>

  <div class="cp-member-sidebar-bottom">

    <a href="../public/accueil.php" class="cp-member-nav-link">
      <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
      <span>Retour au site</span>
    </a>

    <a href="../public/deconnexion.php" class="cp-member-nav-link">
      <i class="bi bi-power" aria-hidden="true"></i>
      <span>Déconnexion</span>
    </a>

  </div>

</aside>
