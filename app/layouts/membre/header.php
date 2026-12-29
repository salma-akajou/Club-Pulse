<?php
/*
 * En-tête partagée par toutes les pages de l'espace membre.
 * Variables attendues avant l'inclusion :
 * - $titrePage : titre affiché (ex. "Tableau de bord")
 * - $sousTitrePage : phrase d'introduction sous le titre (déjà échappée)
 * - $utilisateur : tableau associatif (nom, prenom) du membre connecté
 */
$initiales = mb_strtoupper(mb_substr($utilisateur['prenom'], 0, 1) . mb_substr($utilisateur['nom'], 0, 1));
?>
<header class="cp-member-header">

  <div>
    <h1><?= htmlspecialchars($titrePage) ?></h1>
    <p><?= $sousTitrePage ?></p>
  </div>

  <a href="mon-profil.php" class="cp-member-user">
    <span class="cp-member-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

    <span class="cp-member-user-info">
      <strong><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></strong>
      <span>Membre</span>
    </span>
  </a>

</header>
