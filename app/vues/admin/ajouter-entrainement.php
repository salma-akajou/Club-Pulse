<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/AjouterEntrainementControleur.php';

$controleur = new AjouterEntrainementControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'entrainements';
$titrePage = 'Ajouter un entraînement';
$sousTitrePage = 'Planifiez une nouvelle séance pour un groupe du club.';
$utilisateur = $donnees['utilisateur'];
$erreurs = $donnees['erreurs'];
$valeurs = $donnees['valeurs'];

$groupesParActivite = [];
foreach ($donnees['groupes'] as $groupe) {
    $groupesParActivite[$groupe['activite_nom']][] = $groupe;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Ajouter un entraînement — Club Pulse</title>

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

    <main class="cp-training-form-page">

      <a href="entrainements.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux entraînements
      </a>

      <section class="cp-admin-panel cp-admin-form-panel" aria-labelledby="titre-formulaire">

        <div class="cp-admin-form-heading">
          <i class="bi bi-calendar-event" aria-hidden="true"></i>
          <h2 id="titre-formulaire">Informations de la séance</h2>
        </div>

        <form method="post" novalidate>

          <!-- GROUPE -->
          <div class="cp-admin-form-field">
            <label for="groupe" class="form-label">Groupe</label>

            <select
              id="groupe"
              name="id_groupe"
              class="form-select<?= isset($erreurs['id_groupe']) ? ' is-invalid' : '' ?>"
            >
              <option value="" <?= $valeurs['id_groupe'] === '' ? 'selected' : '' ?> disabled>Sélectionnez un groupe</option>

              <?php foreach ($groupesParActivite as $nomActivite => $groupes): ?>
                <optgroup label="<?= htmlspecialchars($nomActivite) ?>">
                  <?php foreach ($groupes as $groupe): ?>
                    <option value="<?= (int) $groupe['id_groupe'] ?>" <?= (int) $valeurs['id_groupe'] === (int) $groupe['id_groupe'] ? 'selected' : '' ?>>
                      <?= htmlspecialchars($nomActivite . ' — ' . $groupe['nom']) ?>
                    </option>
                  <?php endforeach; ?>
                </optgroup>
              <?php endforeach; ?>
            </select>

            <?php if (isset($erreurs['id_groupe'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['id_groupe']) ?></div>
            <?php endif; ?>
          </div>

          <div class="row">

            <!-- DATE -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="date_seance" class="form-label">Date</label>

                <input
                  type="date"
                  id="date_seance"
                  name="date_seance"
                  class="form-control<?= isset($erreurs['date_seance']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($valeurs['date_seance']) ?>"
                >

                <?php if (isset($erreurs['date_seance'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['date_seance']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- LIEU -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="lieu" class="form-label">Lieu</label>

                <input
                  type="text"
                  id="lieu"
                  name="lieu"
                  class="form-control<?= isset($erreurs['lieu']) ? ' is-invalid' : '' ?>"
                  placeholder="Ex. : Salle 1"
                  value="<?= htmlspecialchars($valeurs['lieu']) ?>"
                >

                <?php if (isset($erreurs['lieu'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['lieu']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- DÉBUT -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="heure_debut" class="form-label">Heure de début</label>

                <input
                  type="time"
                  id="heure_debut"
                  name="heure_debut"
                  class="form-control<?= isset($erreurs['heure_debut']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($valeurs['heure_debut']) ?>"
                >

                <?php if (isset($erreurs['heure_debut'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['heure_debut']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <!-- FIN -->
            <div class="col-md-6">
              <div class="cp-admin-form-field">
                <label for="heure_fin" class="form-label">Heure de fin</label>

                <input
                  type="time"
                  id="heure_fin"
                  name="heure_fin"
                  class="form-control<?= isset($erreurs['heure_fin']) ? ' is-invalid' : '' ?>"
                  value="<?= htmlspecialchars($valeurs['heure_fin']) ?>"
                >

                <?php if (isset($erreurs['heure_fin'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($erreurs['heure_fin']) ?></div>
                <?php endif; ?>
              </div>
            </div>

          </div>

          <!-- ENTRAÎNEUR -->
          <div class="cp-admin-form-field">
            <label for="nom_entraineur" class="form-label">Nom de l’entraîneur</label>

            <input
              type="text"
              id="nom_entraineur"
              name="nom_entraineur"
              class="form-control<?= isset($erreurs['nom_entraineur']) ? ' is-invalid' : '' ?>"
              placeholder="Ex. : Nadia Benali"
              value="<?= htmlspecialchars($valeurs['nom_entraineur']) ?>"
            >

            <?php if (isset($erreurs['nom_entraineur'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($erreurs['nom_entraineur']) ?></div>
            <?php endif; ?>
          </div>

          <!-- STATUT -->
          <div class="cp-admin-form-field">
            <label for="statut" class="form-label">Statut</label>

            <select id="statut" name="statut" class="form-select">
              <option value="prévu" <?= $valeurs['statut'] === 'prévu' ? 'selected' : '' ?>>Prévu</option>
              <option value="annulé" <?= $valeurs['statut'] === 'annulé' ? 'selected' : '' ?>>Annulé</option>
            </select>
          </div>

          <!-- ACTIONS -->
          <div class="cp-admin-form-actions">
            <a href="entrainements.php" class="cp-admin-form-cancel">Annuler</a>

            <button type="submit" class="cp-admin-orange-button">Ajouter l’entraînement</button>
          </div>

        </form>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
