<?php

session_start();

// Page réservée aux membres connectés.
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['utilisateur_role'] !== 'membre') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/TableauDeBordControleur.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateFr(string $date, array $mois): string
{
    $horodatage = strtotime($date);

    return (int) date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)];
}

function formaterHeure(string $heure): string
{
    return substr($heure, 0, 5);
}

$pageActuelle = 'tableau-de-bord';
$titrePage = 'Tableau de bord';
$sousTitrePage = 'Bonjour ' . htmlspecialchars($donnees['utilisateur']['prenom']) . ', voici les nouvelles de votre club.';
$utilisateur = $donnees['utilisateur'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Tableau de bord — Club Pulse</title>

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

    <main>

      <!-- RÉSUMÉ -->
      <section class="cp-member-summary" aria-label="Résumé de votre espace">
        <div class="row g-3 g-xl-4">

          <div class="col-md-4">
            <article class="cp-member-stat">

              <div class="cp-member-stat-label">
                <i class="bi bi-people-fill" aria-hidden="true"></i>
                <h2>Mon groupe</h2>
              </div>

              <p class="cp-member-stat-value"><?= htmlspecialchars($donnees['groupe']['nom']) ?></p>
              <p class="cp-member-stat-detail">Activité : <?= htmlspecialchars($donnees['activite']['nom']) ?></p>

            </article>
          </div>

          <div class="col-md-4">
            <article class="cp-member-stat">

              <div class="cp-member-stat-label">
                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                <h2>Prochain entraînement</h2>
              </div>

              <?php if ($donnees['prochaineSeance'] !== null): ?>
                <p class="cp-member-stat-value">
                  <?= formaterDateFr($donnees['prochaineSeance']['date_seance'], $mois) ?>
                </p>
                <p class="cp-member-stat-detail">
                  <?= formaterHeure($donnees['prochaineSeance']['heure_debut']) ?> –
                  <?= formaterHeure($donnees['prochaineSeance']['heure_fin']) ?>
                </p>
              <?php else: ?>
                <p class="cp-member-stat-value">Aucune séance prévue</p>
                <p class="cp-member-stat-detail">Consultez le planning du groupe</p>
              <?php endif; ?>

            </article>
          </div>

          <div class="col-md-4">
            <article class="cp-member-stat">

              <div class="cp-member-stat-label">
                <i class="bi bi-wallet2" aria-hidden="true"></i>
                <h2>Cotisations non payées</h2>
              </div>

              <p class="cp-member-stat-value">
                <?= $donnees['nombreCotisationsNonPayees'] ?> cotisation<?= $donnees['nombreCotisationsNonPayees'] > 1 ? 's' : '' ?>
              </p>
              <p class="cp-member-stat-detail">
                <?= number_format($donnees['totalNonPaye'], 2, ',', ' ') ?> € à régler au club
              </p>

            </article>
          </div>

        </div>
      </section>

      <!-- ENTRAÎNEMENTS ET COTISATION -->
      <div class="row g-4 cp-member-middle">

        <div class="col-xl-7">
          <section class="cp-member-panel cp-member-training-panel" aria-labelledby="titre-entrainements">

            <div class="cp-member-panel-header">
              <h2 id="titre-entrainements">Prochains entraînements</h2>

              <a href="mes-entrainements.php" class="cp-member-text-link">
                Voir le planning
                <span aria-hidden="true">→</span>
              </a>
            </div>

            <?php if (!empty($donnees['prochainesSeances'])): ?>
              <div class="table-responsive">
                <table class="table cp-member-table">
                  <caption class="visually-hidden">
                    Les prochaines séances du groupe <?= htmlspecialchars($donnees['groupe']['nom']) ?>.
                  </caption>

                  <thead>
                    <tr>
                      <th scope="col">Date</th>
                      <th scope="col">Horaire</th>
                      <th scope="col">Lieu</th>
                      <th scope="col">Statut</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php foreach ($donnees['prochainesSeances'] as $seance): ?>
                      <tr>
                        <td>
                          <time datetime="<?= $seance['date_seance'] ?>">
                            <?= date('d/m/Y', strtotime($seance['date_seance'])) ?>
                          </time>
                        </td>
                        <td>
                          <?= formaterHeure($seance['heure_debut']) ?> –
                          <?= formaterHeure($seance['heure_fin']) ?>
                        </td>
                        <td><?= htmlspecialchars($seance['lieu']) ?></td>
                        <td>
                          <span class="cp-member-badge cp-badge-planned">Prévu</span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>

                </table>
              </div>
            <?php else: ?>
              <p class="cp-member-stat-detail">Aucun entraînement à venir pour votre groupe.</p>
            <?php endif; ?>

          </section>
        </div>

        <div class="col-xl-5">
          <section class="cp-member-panel cp-member-payment-panel" aria-labelledby="titre-cotisation">

            <h2 id="titre-cotisation" class="cp-member-payment-title">
              <i class="bi bi-wallet2" aria-hidden="true"></i>
              À régler
            </h2>

            <?php if ($donnees['prochaineCotisation'] !== null): ?>

              <h3><?= formaterDateFr($donnees['prochaineCotisation']['periode'], $mois) ?></h3>

              <div class="cp-member-payment-amount">
                <p><?= number_format((float) $donnees['prochaineCotisation']['montant'], 2, ',', ' ') ?> €</p>

                <span class="cp-member-badge cp-badge-unpaid">Non payée</span>
              </div>

              <p class="cp-member-payment-due">
                Échéance :
                <time datetime="<?= $donnees['prochaineCotisation']['date_echeance'] ?>">
                  <?= date('d/m/Y', strtotime($donnees['prochaineCotisation']['date_echeance'])) ?>
                </time>
              </p>

            <?php else: ?>
              <p>Aucune cotisation en attente de paiement.</p>
            <?php endif; ?>

            <a href="mes-cotisations.php" class="cp-member-outline-button">
              Voir mes cotisations
              <span aria-hidden="true">→</span>
            </a>

          </section>
        </div>

      </div>

      <!-- ANNONCES -->
      <section class="cp-member-panel cp-member-news-panel" aria-labelledby="titre-annonces">

        <div class="cp-member-panel-header">
          <h2 id="titre-annonces">Dernières annonces</h2>

          <a href="annonces.php" class="cp-member-text-link">
            Toutes les annonces
            <span aria-hidden="true">→</span>
          </a>
        </div>

        <div class="row g-4">

          <?php foreach ($donnees['annonces'] as $annonce): ?>
            <?php
            $premierParagraphe = preg_split('/\n\s*\n/', trim($annonce['contenu']))[0];
            $extrait = mb_strlen($premierParagraphe) > 110 ? mb_substr($premierParagraphe, 0, 110) . '…' : $premierParagraphe;
            ?>
            <div class="col-lg-6">
              <article class="cp-member-news-item">

                <a
                  href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                  class="cp-member-news-photo"
                  aria-label="Lire : <?= htmlspecialchars($annonce['titre']) ?>"
                >
                  <img
                    src="../../assets/images/<?= htmlspecialchars($annonce['image']) ?>"
                    alt=""
                    width="480"
                    height="320"
                    loading="lazy"
                  >
                </a>

                <div class="cp-member-news-content">
                  <time datetime="<?= date('Y-m-d', strtotime($annonce['date_publication'])) ?>">
                    <?= date('d/m/Y', strtotime($annonce['date_publication'])) ?>
                  </time>

                  <h3>
                    <a href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>">
                      <?= htmlspecialchars($annonce['titre']) ?>
                    </a>
                  </h3>

                  <span class="cp-member-badge <?= $annonce['visibilite'] === 'publique' ? 'cp-badge-public' : 'cp-badge-members' ?>">
                    <?= $annonce['visibilite'] === 'publique' ? 'Publique' : 'Membres' ?>
                  </span>

                  <a
                    href="detail-annonce.php?id=<?= (int) $annonce['id_annonce'] ?>"
                    class="cp-member-text-link"
                    aria-label="Lire la suite : <?= htmlspecialchars($annonce['titre']) ?>"
                  >
                    Lire la suite
                    <span aria-hidden="true">→</span>
                  </a>
                </div>

              </article>
            </div>
          <?php endforeach; ?>

        </div>

      </section>

    </main>

    <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  </div>

</body>
</html>
