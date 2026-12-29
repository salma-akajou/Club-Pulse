<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'administrateur') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/DetailDemandeControleur.php';

$controleur = new DetailDemandeControleur();
$donnees = $controleur->afficher();

if ($donnees === null) {
    header('Location: demandes-adhesion.php');
    exit;
}

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateFr(string $dateHeure, array $mois): string
{
    $horodatage = strtotime($dateHeure);

    return (int) date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}

$demande = $donnees['demande'];
$utilisateur = $donnees['utilisateur'];

$pageActuelle = 'demandes-adhesion';
$titrePage = 'Détail d’une demande';
$sousTitrePage = 'Consultez la demande et choisissez la décision à appliquer.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail d’une demande — Club Pulse</title>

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

    <main class="cp-request-detail-page">

      <a href="demandes-adhesion.php" class="cp-admin-text-link">
        <span aria-hidden="true">←</span>
        Retour aux demandes
      </a>

      <!-- INFORMATIONS DU CANDIDAT -->
      <section class="cp-admin-panel cp-group-detail-overview" aria-labelledby="titre-candidat">

        <div class="cp-group-detail-identity">
          <i class="bi bi-person-vcard-fill" aria-hidden="true"></i>

          <div>
            <h2 id="titre-candidat"><?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?></h2>

            <div class="cp-group-detail-meta">
              <?php if ($demande['statut'] === 'en attente'): ?>
                <span class="cp-admin-badge cp-request-pending">En attente</span>
              <?php elseif ($demande['statut'] === 'acceptée'): ?>
                <span class="cp-admin-badge cp-request-accepted">Acceptée</span>
              <?php else: ?>
                <span class="cp-admin-badge cp-request-refused">Refusée</span>
              <?php endif; ?>

              <span>Activité souhaitée : <?= htmlspecialchars($donnees['activite']['nom']) ?></span>
            </div>
          </div>
        </div>

      </section>

      <!-- COORDONNÉES -->
      <section class="cp-admin-panel" aria-labelledby="titre-coordonnees">

        <div class="cp-group-detail-section-heading">
          <h2 id="titre-coordonnees">Coordonnées</h2>
          <p>Les informations transmises par le candidat lors de sa demande.</p>
        </div>

        <dl class="cp-request-details">
          <div>
            <dt>Adresse e-mail</dt>
            <dd><?= htmlspecialchars($demande['email']) ?></dd>
          </div>

          <div>
            <dt>Téléphone</dt>
            <dd><?= htmlspecialchars($demande['telephone']) ?></dd>
          </div>

          <div>
            <dt>Date de demande</dt>
            <dd>
              <time datetime="<?= date('Y-m-d', strtotime($demande['date_demande'])) ?>">
                <?= date('d/m/Y', strtotime($demande['date_demande'])) ?>
              </time>
            </dd>
          </div>
        </dl>

      </section>

      <?php if ($demande['statut'] === 'en attente'): ?>

        <!-- DÉCISION -->
        <div class="row g-4">

          <!-- ACCEPTATION -->
          <div class="col-xl-6">
            <section class="cp-admin-panel cp-request-decision-card cp-request-decision-card--accepter" aria-labelledby="titre-acceptation">

              <h2 id="titre-acceptation" class="cp-request-decision-title">
                <i class="bi bi-people-fill" aria-hidden="true"></i>
                Accepter la demande
              </h2>

              <p class="cp-request-decision-intro">
                Choisissez un groupe de l’activité <?= htmlspecialchars($donnees['activite']['nom']) ?>.
              </p>

              <form method="post" action="detail-demande.php?id=<?= (int) $demande['id_demande'] ?>" class="cp-request-decision-form" novalidate>
                <input type="hidden" name="action" value="accepter">

                <div class="cp-admin-form-field">
                  <label for="groupe" class="form-label">
                    Groupe d’affectation
                  </label>

                  <select
                    id="groupe"
                    name="id_groupe"
                    class="form-select<?= isset($donnees['erreursAcceptation']['id_groupe']) ? ' is-invalid' : '' ?>"
                    aria-describedby="aide-groupe"
                  >
                    <option value="" selected disabled>Sélectionnez un groupe</option>

                    <?php foreach ($donnees['groupes'] as $groupe): ?>
                      <option value="<?= (int) $groupe['id_groupe'] ?>">
                        <?= htmlspecialchars($groupe['nom']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>

                  <p id="aide-groupe" class="cp-admin-form-hint">
                    Le compte sera créé avec le mot de passe choisi lors de la demande.
                  </p>

                  <?php if (isset($donnees['erreursAcceptation']['id_groupe'])): ?>
                    <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreursAcceptation']['id_groupe']) ?></div>
                  <?php endif; ?>
                </div>

                <button type="submit" class="cp-admin-orange-button cp-request-decision-button">
                  Accepter et créer le compte
                </button>

              </form>

            </section>
          </div>

          <!-- REFUS -->
          <div class="col-xl-6">
            <section class="cp-admin-panel cp-request-decision-card cp-request-decision-card--refuser" aria-labelledby="titre-refus">

              <h2 id="titre-refus" class="cp-request-decision-title">
                <i class="bi bi-slash-circle" aria-hidden="true"></i>
                Refuser la demande
              </h2>

              <p class="cp-request-decision-intro">
                Indiquez la raison du refus.
              </p>

              <form method="post" action="detail-demande.php?id=<?= (int) $demande['id_demande'] ?>" class="cp-request-decision-form" novalidate>
                <input type="hidden" name="action" value="refuser">

                <div class="cp-admin-form-field">
                  <label for="motif_refus" class="form-label">
                    Motif de refus
                  </label>

                  <textarea
                    id="motif_refus"
                    name="motif_refus"
                    class="form-control<?= isset($donnees['erreursRefus']['motif_refus']) ? ' is-invalid' : '' ?>"
                    rows="3"
                    placeholder="Expliquez le motif du refus…"
                  ><?= isset($_POST['motif_refus']) ? htmlspecialchars($_POST['motif_refus']) : '' ?></textarea>

                  <?php if (isset($donnees['erreursRefus']['motif_refus'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreursRefus']['motif_refus']) ?></div>
                  <?php endif; ?>
                </div>

                <button type="submit" class="cp-request-refuse-button cp-request-decision-button">
                  Refuser la demande
                </button>

              </form>

            </section>
          </div>

        </div>

      <?php elseif ($demande['statut'] === 'acceptée'): ?>

        <!-- DÉCISION -->
        <section class="cp-admin-panel cp-request-decision-card cp-request-decision-card--accepter" aria-labelledby="titre-decision">

          <h2 id="titre-decision" class="cp-request-decision-title">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            Demande acceptée
          </h2>

          <p class="cp-request-decision-intro">
            Acceptée le <?= formaterDateFr($demande['date_traitement'], $mois) ?>. Le compte membre a été créé.
          </p>

          <?php if ($donnees['groupeAffecte'] !== null): ?>
            <div class="cp-request-motif cp-request-motif--accepter">
              <span class="cp-admin-badge cp-request-accepted">Groupe affecté</span>
              <p class="cp-request-motif-texte"><?= htmlspecialchars($donnees['groupeAffecte']) ?></p>
            </div>
          <?php endif; ?>

        </section>

      <?php else: ?>

        <!-- DÉCISION -->
        <section class="cp-admin-panel cp-request-decision-card cp-request-decision-card--refuser" aria-labelledby="titre-decision">

          <h2 id="titre-decision" class="cp-request-decision-title">
            <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
            Demande refusée
          </h2>

          <p class="cp-request-decision-intro">
            Refusée le <?= formaterDateFr($demande['date_traitement'], $mois) ?>.
          </p>

          <div class="cp-request-motif">
            <span class="cp-admin-badge cp-request-refused">Motif du refus</span>
            <p class="cp-request-motif-texte"><?= nl2br(htmlspecialchars($demande['motif_refus'])) ?></p>
          </div>

        </section>

      <?php endif; ?>

    </main>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </div>

</body>
</html>
