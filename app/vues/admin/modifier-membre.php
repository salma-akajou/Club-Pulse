<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/ModifierMembreControleur.php';

$controleur = new ModifierMembreControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: membres.php');
    exit;
}

$pageActuelle = 'membres';
$titrePage = 'Modifier un membre';
$sousTitrePage = 'Mettez à jour les coordonnées et l’affectation du membre.';
$utilisateur = $donnees['utilisateur'];
$membre = $donnees['membre'];
$erreurs = $donnees['erreurs'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier un membre — Club Pulse</title>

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

<body class="cp-admin-page">

  <?php require __DIR__ . '/../../layouts/admin/sidebar.php'; ?>

  <div class="cp-admin-main">

    <?php require __DIR__ . '/../../layouts/admin/header.php'; ?>

    <main class="cp-edit-member-page">

      <a href="membres.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux membres
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-label="Modifier les informations du membre">

        <?php if ($donnees['succes']): ?>
          <p class="cp-admin-form-message cp-admin-form-message--succes" role="status">Les modifications ont bien été enregistrées.</p>
        <?php endif; ?>

        <form method="post" novalidate>

          <!-- COORDONNÉES -->
          <fieldset class="cp-edit-member-section">

            <legend class="cp-edit-member-legend">
              <i class="bi bi-person-fill" aria-hidden="true"></i>
              Informations du membre
            </legend>

            <div class="row g-3">

              <div class="col-md-6">
                <div class="cp-admin-form-field">
                  <label for="nom" class="form-label">Nom</label>

                  <input
                    type="text"
                    id="nom"
                    name="nom"
                    class="form-control<?= isset($erreurs['nom']) ? ' is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($membre['nom']) ?>"
                    autocomplete="family-name"
                  >

                  <?php if (isset($erreurs['nom'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs['nom']) ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-md-6">
                <div class="cp-admin-form-field">
                  <label for="prenom" class="form-label">Prénom</label>

                  <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    class="form-control<?= isset($erreurs['prenom']) ? ' is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($membre['prenom']) ?>"
                    autocomplete="given-name"
                  >

                  <?php if (isset($erreurs['prenom'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs['prenom']) ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-md-6">
                <div class="cp-admin-form-field">
                  <label for="email" class="form-label">Adresse e-mail</label>

                  <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control<?= isset($erreurs['email']) ? ' is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($membre['email']) ?>"
                    autocomplete="email"
                  >

                  <?php if (isset($erreurs['email'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs['email']) ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-md-6">
                <div class="cp-admin-form-field">
                  <label for="telephone" class="form-label">Téléphone</label>

                  <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    class="form-control<?= isset($erreurs['telephone']) ? ' is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($membre['telephone']) ?>"
                    autocomplete="tel"
                  >

                  <?php if (isset($erreurs['telephone'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($erreurs['telephone']) ?></div>
                  <?php endif; ?>
                </div>
              </div>

            </div>
          </fieldset>

          <!-- GROUPE -->
          <fieldset class="cp-edit-member-section">

            <legend class="cp-edit-member-legend">
              <i class="bi bi-people-fill" aria-hidden="true"></i>
              Affectation au groupe
            </legend>

            <div class="cp-admin-form-field">
              <label for="groupe" class="form-label">Groupe</label>

              <select
                id="groupe"
                name="id_groupe"
                class="form-select<?= isset($erreurs['id_groupe']) ? ' is-invalid' : '' ?>"
                aria-describedby="aide-groupe"
              >
                <?php foreach ($donnees['groupes'] as $groupe): ?>
                  <option value="<?= (int) $groupe['id_groupe'] ?>" <?= (int) $membre['id_groupe'] === (int) $groupe['id_groupe'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($donnees['activite']['nom'] . ' — ' . $groupe['nom']) ?>
                  </option>
                <?php endforeach; ?>
              </select>

              <?php if (isset($erreurs['id_groupe'])): ?>
                <div class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['id_groupe']) ?></div>
              <?php endif; ?>

              <p id="aide-groupe" class="cp-admin-form-hint">
                Le membre ne peut être affecté qu’à un groupe de l’activité <?= htmlspecialchars($donnees['activite']['nom']) ?>, retenue lors de son adhésion.
              </p>
            </div>

          </fieldset>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="membres.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Enregistrer les modifications</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
