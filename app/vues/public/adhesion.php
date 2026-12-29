<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/AdhesionControleur.php';

$controleur = new AdhesionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'adhesion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Demande d’adhésion — Club Pulse</title>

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

<body class="activities-page adhesion-page">

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main>

    <!-- FIL D’ARIANE -->
    <div class="cp-adhesion-breadcrumb">
      <div class="container">
        <nav aria-label="Fil d’Ariane">
          <ol class="cp-breadcrumb">
            <li><a href="accueil.php">Accueil</a></li>
            <li aria-current="page">Demande d’adhésion</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- INTRODUCTION -->
    <section class="cp-adhesion-intro" aria-labelledby="titre-page">
      <div class="container">

        <p class="cp-eyebrow">Le premier pas commence ici</p>

        <h1 id="titre-page" class="cp-page-title">Rejoignez le mouvement.</h1>

        <p class="cp-intro-text">
          Envoyez votre demande et partagez votre passion du sport
          avec Club Pulse.
        </p>

      </div>
    </section>

    <!-- PRÉSENTATION ET FORMULAIRE -->
    <section class="cp-adhesion-section" aria-label="Faire une demande d’adhésion">
      <div class="container">
        <div class="row g-4">

          <!-- COLONNE GAUCHE -->
          <div class="col-lg-5">

            <div class="cp-adhesion-visual">
              <img
                src="../../assets/images/hero-club.png"
                alt="Des membres du club partagent un moment convivial sur un terrain de sport"
                width="720"
                height="480"
              >
            </div>

            <div class="cp-adhesion-presentation">
              <h2>Le sport, ensemble.</h2>

              <p>
                Une équipe, de l’énergie et le plaisir
                de progresser à votre rythme.
              </p>
            </div>

            <aside class="cp-adhesion-info" aria-labelledby="titre-apres-demande">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v6"/>
                <circle cx="12" cy="7.5" r="1" fill="currentColor" stroke="none"/>
              </svg>

              <div>
                <h3 id="titre-apres-demande">Et après votre demande ?</h3>

                <p>
                  L’administration étudie votre demande.
                  Après acceptation, votre compte est créé
                  et un groupe vous est attribué.
                </p>
              </div>
            </aside>

          </div>

          <!-- COLONNE DROITE -->
          <div class="col-lg-7">

            <div class="cp-adhesion-card">

              <h2>Votre demande d’adhésion</h2>

                <form method="post" action="adhesion.php" novalidate>

                  <div class="row g-3">

                    <!-- NOM -->
                    <div class="col-sm-6">
                      <label class="form-label" for="nom">
                        Nom
                      </label>

                      <input
                        type="text"
                        class="form-control<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>"
                        id="nom"
                        name="nom"
                        placeholder="Votre nom"
                        autocomplete="family-name"
                        value="<?= htmlspecialchars($donnees['valeurs']['nom']) ?>"
                      >
                      <?php if (isset($donnees['erreurs']['nom'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- PRÉNOM -->
                    <div class="col-sm-6">
                      <label class="form-label" for="prenom">
                        Prénom
                      </label>

                      <input
                        type="text"
                        class="form-control<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>"
                        id="prenom"
                        name="prenom"
                        placeholder="Votre prénom"
                        autocomplete="given-name"
                        value="<?= htmlspecialchars($donnees['valeurs']['prenom']) ?>"
                      >
                      <?php if (isset($donnees['erreurs']['prenom'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- EMAIL -->
                    <div class="col-12">
                      <label class="form-label" for="email">
                        Adresse e-mail
                      </label>

                      <input
                        type="email"
                        class="form-control<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
                        id="email"
                        name="email"
                        placeholder="vous@exemple.fr"
                        autocomplete="email"
                        value="<?= htmlspecialchars($donnees['valeurs']['email']) ?>"
                      >
                      <?php if (isset($donnees['erreurs']['email'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- TÉLÉPHONE -->
                    <div class="col-12">
                      <label class="form-label" for="telephone">
                        Téléphone
                      </label>

                      <input
                        type="tel"
                        class="form-control<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>"
                        id="telephone"
                        name="telephone"
                        placeholder="Votre numéro de téléphone"
                        autocomplete="tel"
                        value="<?= htmlspecialchars($donnees['valeurs']['telephone']) ?>"
                      >
                      <?php if (isset($donnees['erreurs']['telephone'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- ACTIVITÉ -->
                    <div class="col-12">
                      <label class="form-label" for="activite">
                        Activité souhaitée
                      </label>

                      <select
                        class="form-select<?= isset($donnees['erreurs']['id_activite']) ? ' is-invalid' : '' ?>"
                        id="activite"
                        name="id_activite"
                      >
                        <option value="" <?= $donnees['activiteChoisie'] === 0 ? 'selected' : '' ?> disabled>
                          Choisissez une activité
                        </option>

                        <?php foreach ($donnees['activites'] as $activite): ?>
                          <option
                            value="<?= (int) $activite['id_activite'] ?>"
                            <?= $donnees['activiteChoisie'] === (int) $activite['id_activite'] ? 'selected' : '' ?>
                          >
                            <?= htmlspecialchars($activite['nom']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <?php if (isset($donnees['erreurs']['id_activite'])): ?>
                        <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['id_activite']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- MOT DE PASSE -->
                    <div class="col-sm-6">
                      <label class="form-label" for="mot_de_passe">
                        Mot de passe
                      </label>

                      <input
                        type="password"
                        class="form-control<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="8 caractères minimum"
                        autocomplete="new-password"
                      >
                      <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
                      <?php endif; ?>
                    </div>

                    <!-- CONFIRMATION DU MOT DE PASSE -->
                    <div class="col-sm-6">
                      <label class="form-label" for="confirmation_mot_de_passe">
                        Confirmer le mot de passe
                      </label>

                      <input
                        type="password"
                        class="form-control<?= isset($donnees['erreurs']['confirmation_mot_de_passe']) ? ' is-invalid' : '' ?>"
                        id="confirmation_mot_de_passe"
                        name="confirmation_mot_de_passe"
                        placeholder="Ressaisissez le mot de passe"
                        autocomplete="new-password"
                      >
                      <?php if (isset($donnees['erreurs']['confirmation_mot_de_passe'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['confirmation_mot_de_passe']) ?></div>
                      <?php endif; ?>
                    </div>

                  </div>

                  <button type="submit" class="cp-button cp-button-orange cp-adhesion-submit">
                    Envoyer ma demande
                    <span aria-hidden="true">→</span>
                  </button>

                </form>

            </div>

          </div>

        </div>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <!-- Menu mobile -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Vérifie que les deux mots de passe saisis sont identiques.
    const motDePasse = document.getElementById("mot_de_passe");
    const confirmationMotDePasse = document.getElementById("confirmation_mot_de_passe");

    if (motDePasse && confirmationMotDePasse) {
      function verifierConfirmation() {
        if (confirmationMotDePasse.value !== motDePasse.value) {
          confirmationMotDePasse.setCustomValidity(
            "Les deux mots de passe doivent être identiques."
          );
        } else {
          confirmationMotDePasse.setCustomValidity("");
        }
      }

      motDePasse.addEventListener("input", verifierConfirmation);
      confirmationMotDePasse.addEventListener("input", verifierConfirmation);
    }
  </script>

</body>
</html>
