<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/MonProfilControleur.php';

$controleur = new MonProfilControleur();
$donnees = $controleur->afficher();

$utilisateur = $donnees['utilisateur'];
$initiales = mb_strtoupper(mb_substr($utilisateur['prenom'], 0, 1) . mb_substr($utilisateur['nom'], 0, 1));

$pageActuelle = 'mon-profil';
$titrePage = 'Mon profil';
$sousTitrePage = 'Modifiez vos informations personnelles et votre mot de passe.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon profil — Club Pulse</title>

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

    <main class="cp-profile-page">

      <!-- IDENTITÉ -->
      <section class="cp-member-panel cp-profile-identity" aria-labelledby="nom-membre">
        <span class="cp-profile-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

        <div class="cp-profile-identity-content">
          <h2 id="nom-membre"><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h2>

          <div class="cp-profile-identity-details">
            <span class="cp-member-badge cp-badge-members">Membre</span>
            <p><?= htmlspecialchars($donnees['activite']['nom'] . ' — ' . $donnees['groupe']['nom']) ?></p>
          </div>
        </div>
      </section>

      <div class="row g-4">

        <!-- INFORMATIONS PERSONNELLES -->
        <div class="col-xl-6">
          <section class="cp-member-panel cp-profile-card" aria-labelledby="titre-informations">

            <h2 id="titre-informations" class="cp-profile-card-title">
              <i class="bi bi-person" aria-hidden="true"></i>
              Mes informations
            </h2>

            <form method="post" action="mon-profil.php" class="cp-profile-form" novalidate>
              <input type="hidden" name="formulaire" value="infos">

              <div class="cp-profile-field">
                <label for="nom" class="form-label">Nom</label>

                <input
                  type="text"
                  id="nom"
                  name="nom"
                  class="form-control<?= isset($donnees['erreursInfos']['nom']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                  autocomplete="family-name"
                >
                <?php if (isset($donnees['erreursInfos']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['nom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-field">
                <label for="prenom" class="form-label">Prénom</label>

                <input
                  type="text"
                  id="prenom"
                  name="prenom"
                  class="form-control<?= isset($donnees['erreursInfos']['prenom']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                  autocomplete="given-name"
                >
                <?php if (isset($donnees['erreursInfos']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['prenom']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-field">
                <label for="email" class="form-label">Adresse e-mail</label>

                <input
                  type="email"
                  id="email"
                  name="email"
                  class="form-control<?= isset($donnees['erreursInfos']['email']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($utilisateur['email']) ?>"
                  autocomplete="email"
                >
                <?php if (isset($donnees['erreursInfos']['email'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-field">
                <label for="telephone" class="form-label">Téléphone</label>

                <input
                  type="tel"
                  id="telephone"
                  name="telephone"
                  class="form-control<?= isset($donnees['erreursInfos']['telephone']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($utilisateur['telephone']) ?>"
                  autocomplete="tel"
                >
                <?php if (isset($donnees['erreursInfos']['telephone'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursInfos']['telephone']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-form-bottom">
                <button type="submit" class="cp-profile-button">
                  Enregistrer les modifications
                </button>

                <?php if ($donnees['succesInfos']): ?>
                  <p class="cp-profile-message" role="status">
                    Vos informations ont été mises à jour.
                  </p>
                <?php endif; ?>
              </div>

            </form>

          </section>
        </div>

        <!-- MOT DE PASSE -->
        <div class="col-xl-6">
          <section class="cp-member-panel cp-profile-card" aria-labelledby="titre-mot-de-passe">

            <h2 id="titre-mot-de-passe" class="cp-profile-card-title">
              <i class="bi bi-lock" aria-hidden="true"></i>
              Mot de passe
            </h2>

            <form method="post" action="mon-profil.php" class="cp-profile-form" novalidate>
              <input type="hidden" name="formulaire" value="mot_de_passe">

              <div class="cp-profile-field">
                <label for="mot_de_passe_actuel" class="form-label">Mot de passe actuel</label>

                <input
                  type="password"
                  id="mot_de_passe_actuel"
                  name="mot_de_passe_actuel"
                  class="form-control<?= isset($donnees['erreursMotDePasse']['mot_de_passe_actuel']) ? ' is-invalid' : '' ?>"
                  placeholder="Saisissez votre mot de passe actuel"
                  autocomplete="current-password"
                >
                <?php if (isset($donnees['erreursMotDePasse']['mot_de_passe_actuel'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursMotDePasse']['mot_de_passe_actuel']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-field">
                <label for="nouveau_mot_de_passe" class="form-label">Nouveau mot de passe</label>

                <input
                  type="password"
                  id="nouveau_mot_de_passe"
                  name="nouveau_mot_de_passe"
                  class="form-control<?= isset($donnees['erreursMotDePasse']['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>"
                  placeholder="Saisissez un nouveau mot de passe"
                  autocomplete="new-password"
                  aria-describedby="aide-mot-de-passe"
                >
                <p id="aide-mot-de-passe" class="cp-profile-hint">Au moins 8 caractères.</p>
                <?php if (isset($donnees['erreursMotDePasse']['nouveau_mot_de_passe'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreursMotDePasse']['nouveau_mot_de_passe']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-field">
                <label for="confirmation_mot_de_passe" class="form-label">Confirmer le nouveau mot de passe</label>

                <input
                  type="password"
                  id="confirmation_mot_de_passe"
                  name="confirmation_mot_de_passe"
                  class="form-control<?= isset($donnees['erreursMotDePasse']['confirmation_mot_de_passe']) ? ' is-invalid' : '' ?>"
                  placeholder="Confirmez le nouveau mot de passe"
                  autocomplete="new-password"
                >
                <?php if (isset($donnees['erreursMotDePasse']['confirmation_mot_de_passe'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursMotDePasse']['confirmation_mot_de_passe']) ?></div>
                <?php endif; ?>
              </div>

              <div class="cp-profile-form-bottom">
                <button type="submit" class="cp-profile-button">
                  Modifier le mot de passe
                </button>

                <?php if ($donnees['succesMotDePasse']): ?>
                  <p class="cp-profile-message" role="status">
                    Votre mot de passe a été modifié.
                  </p>
                <?php endif; ?>
              </div>

            </form>

          </section>
        </div>

      </div>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

</body>
</html>
