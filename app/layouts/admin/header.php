<?php
/*
 * En-tête partagée par toutes les pages de l'espace administrateur.
 * Variables attendues avant l'inclusion :
 * - $titrePage : titre affiché (ex. "Tableau de bord")
 * - $sousTitrePage : phrase d'introduction sous le titre (déjà échappée)
 * - $utilisateur : tableau associatif (nom, prenom) de l'administrateur connecté
 */
$initiales = mb_strtoupper(mb_substr($utilisateur['prenom'], 0, 1) . mb_substr($utilisateur['nom'], 0, 1));
?>
<header class="cp-admin-header">

  <div>
    <h1><?= htmlspecialchars($titrePage) ?></h1>
    <p><?= $sousTitrePage ?></p>
  </div>

  <div class="cp-admin-user">
    <span class="cp-admin-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

    <div>
      <strong><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></strong>
      <span>Administrateur</span>
    </div>
  </div>

</header>
