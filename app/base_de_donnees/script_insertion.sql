-- ==================================================
-- CLUB PULSE — JEU DE DONNÉES DE TEST
-- À exécuter après script_creation.sql
-- Les activités et annonces reprennent les mêmes noms, textes
-- et images que les maquettes (Conception/maquettes/), pour
-- rester cohérents avec les pages publiques.
-- ==================================================

USE club_pulse;

-- Indique à MySQL que ce fichier est encodé en UTF-8, pour que les
-- accents (é, è, à...) soient enregistrés correctement, quel que soit
-- l'encodage utilisé par défaut lors de l'import (ex. phpMyAdmin).
SET NAMES utf8mb4;

-- --------------------------------------------------
-- ACTIVITE
-- --------------------------------------------------

INSERT INTO ACTIVITE (id_activite, nom, description, image, tarif_mensuel) VALUES
  (1, 'Fitness', 'Le fitness est une activité complète qui vous aide à entretenir votre forme, à gagner en tonus et à vous sentir mieux au quotidien. Accessible à tous, il se pratique dans une ambiance dynamique et bienveillante, où l''entraide et la motivation du groupe font la différence.', 'fitness.png', 29.90),
  (2, 'Football', 'Le football est un sport collectif complet qui allie plaisir du jeu, technique et esprit d''équipe. Accessible à tous les niveaux, il se pratique dans une ambiance conviviale où l''entraide et la progression collective sont au cœur de chaque séance.', 'football.png', 24.90),
  (3, 'Basketball', 'Le basketball développe l''adresse, la coordination et l''esprit d''équipe. Que vous soyez débutant ou joueur confirmé, chaque séance est l''occasion de progresser ensemble dans une ambiance dynamique et bienveillante.', 'basketball.png', 26.90);

-- --------------------------------------------------
-- GROUPE
-- Deux groupes par activité (débutants / confirmés).
-- --------------------------------------------------

INSERT INTO GROUPE (id_groupe, nom, id_activite) VALUES
  (1, 'Fitness débutants',     1),
  (2, 'Fitness confirmés',     1),
  (3, 'Football débutants',    2),
  (4, 'Football confirmés',    2),
  (5, 'Basketball débutants',  3),
  (6, 'Basketball confirmés',  3);

-- --------------------------------------------------
-- UTILISATEUR — administrateur
-- Mot de passe de test pour TOUS les comptes ci-dessous : motdepasse123
-- (haché avec password_hash(), le même hachage est réutilisé pour
-- chaque compte mais correspond bien à "motdepasse123" pour tous).
-- Créé en premier : les membres (plus bas) référencent son id comme
-- traitant de leur demande d'adhésion.
-- --------------------------------------------------

INSERT INTO UTILISATEUR
  (id_utilisateur, nom, prenom, email, telephone, mot_de_passe, role, est_actif, date_creation, id_groupe, id_demande)
VALUES
  (1, 'Admin', 'Administrateur', 'admin@club-pulse.fr', '0600000000', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'administrateur', TRUE, '2026-10-01 09:00:00', NULL, NULL);

-- --------------------------------------------------
-- DEMANDE_ADHESION
-- 3 acceptées (à l'origine des comptes membres créés plus bas),
-- 1 en attente, 1 refusée.
-- --------------------------------------------------

INSERT INTO DEMANDE_ADHESION
  (id_demande, nom, prenom, email, telephone, mot_de_passe, statut, motif_refus, date_demande, date_traitement, id_activite, id_traitant)
VALUES
  (1, 'Morel',    'Lina',   'lina.morel@example.com',    '0611111111', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'acceptée',  NULL, '2026-11-10 10:00:00', '2026-11-11 09:30:00', 1, 1),
  (2, 'Youssouf', 'Karim',  'karim.youssouf@example.com','0622222222', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'acceptée',  NULL, '2026-11-12 14:20:00', '2026-11-13 11:00:00', 2, 1),
  (3, 'Saindou',  'Nora',   'nora.saindou@example.com',  '0633333333', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'acceptée',  NULL, '2026-11-15 08:45:00', '2026-11-16 10:15:00', 3, 1),
  (4, 'Soilihi',  'Ali',    'ali.soilihi@example.com',   '0644444444', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'en attente', NULL, '2026-12-20 16:00:00', NULL, 1, NULL),
  (5, 'Bacar',    'Hassan', 'hassan.bacar@example.com',  '0655555555', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'refusée', 'Groupe complet pour cette saison : nouvelle demande possible à la prochaine rentrée.', '2026-12-05 09:10:00', '2026-12-06 09:00:00', 2, 1);

-- --------------------------------------------------
-- UTILISATEUR — membres
-- Un compte par demande acceptée ci-dessus (id_demande renseigné),
-- plus quelques membres supplémentaires créés directement par
-- l'administrateur (id_demande NULL), répartis sur tous les groupes
-- pour qu'aucun groupe ne reste vide.
-- --------------------------------------------------

INSERT INTO UTILISATEUR
  (id_utilisateur, nom, prenom, email, telephone, mot_de_passe, role, est_actif, date_creation, id_groupe, id_demande)
VALUES
  (2,  'Morel',     'Lina',    'lina.morel@example.com',     '0611111111', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-11-11 09:30:00', 1, 1),
  (3,  'Youssouf',  'Karim',   'karim.youssouf@example.com',  '0622222222', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-11-13 11:00:00', 3, 2),
  (4,  'Saindou',   'Nora',    'nora.saindou@example.com',    '0633333333', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-11-16 10:15:00', 6, 3),
  (5,  'Hamidou',   'Nadia',   'nadia.hamidou@example.com',   '0666600001', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-01 09:00:00', 1, NULL),
  (6,  'Abdou',     'Ahmed',   'ahmed.abdou@example.com',     '0666600002', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-02 09:00:00', 2, NULL),
  (7,  'Issa',      'Fatima',  'fatima.issa@example.com',     '0666600003', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-03 09:00:00', 2, NULL),
  (8,  'Charif',    'Rayan',   'rayan.charif@example.com',    '0666600004', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-04 09:00:00', 3, NULL),
  (9,  'Mlaiki',    'Soraya',  'soraya.mlaiki@example.com',   '0666600005', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-05 09:00:00', 4, NULL),
  (10, 'Attoumani', 'Yacine',  'yacine.attoumani@example.com','0666600006', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-06 09:00:00', 4, NULL),
  (11, 'Combo',     'Leila',   'leila.combo@example.com',     '0666600007', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-07 09:00:00', 5, NULL),
  (12, 'Djae',      'Idriss',  'idriss.djae@example.com',     '0666600008', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-08 09:00:00', 5, NULL),
  (13, 'Chamassi',  'Inès',    'ines.chamassi@example.com',   '0666600009', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'membre', TRUE, '2026-12-09 09:00:00', 6, NULL);

-- --------------------------------------------------
-- ENTRAINEMENT
-- --------------------------------------------------

INSERT INTO ENTRAINEMENT (id_entrainement, date_seance, heure_debut, heure_fin, lieu, nom_entraineur, statut, id_groupe) VALUES
  (1, '2026-12-30', '18:00:00', '19:00:00', 'Salle Pulse 1',        'Nadia Benali',  'prévu',  1),
  (2, '2027-01-06', '18:00:00', '19:00:00', 'Salle Pulse 1',        'Nadia Benali',  'prévu',  1),
  (3, '2026-12-29', '19:00:00', '20:30:00', 'Stade municipal',      'Yanis Diallo',  'prévu',  3),
  (4, '2026-12-22', '19:00:00', '20:30:00', 'Stade municipal',      'Yanis Diallo',  'annulé', 3),
  (5, '2027-01-03', '20:00:00', '21:30:00', 'Gymnase Jean Moulin',  'Claire Petit',  'prévu',  6);

-- --------------------------------------------------
-- COTISATION
-- Montant repris du tarif mensuel de l'activité de chaque membre.
-- --------------------------------------------------

INSERT INTO COTISATION (id_cotisation, periode, montant, date_echeance, statut, date_paiement, id_membre) VALUES
  (1, '2026-11-01', 29.90, '2026-11-10', 'payée',     '2026-11-08', 2),
  (2, '2026-12-01', 29.90, '2026-12-10', 'payée',     '2026-12-05', 2),
  (3, '2026-11-01', 24.90, '2026-11-10', 'payée',     '2026-11-09', 3),
  (4, '2026-12-01', 24.90, '2026-12-10', 'non payée', NULL,         3),
  (5, '2026-11-01', 26.90, '2026-11-10', 'payée',     '2026-11-14', 4),
  (6, '2026-12-01', 26.90, '2026-12-10', 'non payée', NULL,         4);

-- --------------------------------------------------
-- ANNONCE
-- 4 publiques (reprises des maquettes public/annonces.html)
-- et 1 réservée aux membres.
-- --------------------------------------------------

-- Le contenu de chaque annonce est découpé en paragraphes séparés par
-- une ligne vide (\n\n). Le premier paragraphe sert d'accroche ; un
-- paragraphe commençant par "## " est affiché comme un sous-titre.
INSERT INTO ANNONCE (id_annonce, titre, contenu, image, date_publication, visibilite) VALUES
  (1, 'Une nouvelle saison commence',
      'Une nouvelle saison s''ouvre chez Club Pulse : l''occasion de retrouver votre équipe, de bouger et de partager de nouveaux moments ensemble.\n\n## Le plaisir de se retrouver\n\nFitness, football ou basketball : les activités du club vous permettent de pratiquer dans une ambiance conviviale et de progresser à votre rythme, aux côtés de membres motivés et bienveillants.\n\nChaque groupe est encadré par un entraîneur dédié, qui adapte les séances au niveau et aux objectifs de chacun. Débutant ou confirmé, il y a toujours une place pour vous au sein du club.\n\n## Ce qui change cette saison\n\nDe nouveaux groupes ont été ouverts pour répondre à la demande grandissante, notamment en fitness et en basketball. Les horaires ont également été revus pour mieux s''adapter aux disponibilités de tous.\n\nLes tarifs restent inchangés par rapport à la saison précédente, et la cotisation mensuelle continue de couvrir l''accès aux séances ainsi que l''encadrement par nos entraîneurs.\n\n## Et pour la suite ?\n\nDéjà membre ? Retrouvez les informations de votre groupe et les prochaines séances dans votre espace personnel.\n\nVous souhaitez nous rejoindre ? Découvrez nos activités et envoyez votre demande d''adhésion. L''administration vous accompagnera dans votre inscription.',
      'annonce-rentree.png', '2026-12-04 09:00:00', 'publique'),
  (2, 'Les entraînements reprennent',
      'Les séances reprennent au club dès cette semaine, avec un planning renouvelé pour chaque groupe.\n\n## Vérifiez votre planning\n\nLes horaires de certaines séances ont été ajustés depuis la dernière période. Nous vous invitons à consulter votre espace membre pour retrouver le planning à jour de votre groupe, avant de vous déplacer.\n\nLe lieu des séances peut également varier selon les semaines, notamment pour les groupes de football et de basketball qui alternent entre plusieurs terrains.\n\n## Un entraîneur à votre écoute\n\nChaque groupe dispose d''un entraîneur référent, présent à chaque séance pour accompagner la progression de tous les membres. N''hésitez pas à lui faire part de vos questions ou de vos disponibilités.\n\n## En cas d''empêchement\n\nSi vous ne pouvez pas être présent à une séance, pensez à prévenir votre entraîneur en amont. Cela permet de mieux organiser les groupes et d''anticiper d''éventuels changements.',
      'annonce-entrainement.png', '2026-12-01 09:00:00', 'publique'),
  (3, 'Le fitness vous attend',
      'Bougez à votre rythme et partagez des séances motivantes avec le groupe : le fitness reste l''une des activités les plus accessibles du club.\n\n## Une activité pour tous les niveaux\n\nQue vous débutiez tout juste ou que vous pratiquiez déjà régulièrement, les séances de fitness sont pensées pour s''adapter à votre condition physique. L''objectif est avant tout de progresser ensemble, sans pression.\n\nLes groupes « débutants » et « confirmés » permettent à chacun d''évoluer à son rythme, entouré de membres partageant les mêmes objectifs.\n\n## Les bienfaits au quotidien\n\nPratiqué régulièrement, le fitness aide à entretenir sa forme physique, à gagner en tonus musculaire et à réduire le stress du quotidien. C''est aussi l''occasion de rencontrer d''autres membres du club dans une ambiance conviviale.\n\n## Envie d''essayer ?\n\nRejoignez-nous dès maintenant en envoyant une demande d''adhésion depuis le site. Un membre de l''administration reviendra vers vous rapidement pour finaliser votre inscription.',
      'fitness.png', '2026-11-27 09:00:00', 'publique'),
  (4, 'Un nouvel élan pour le club',
      'Club Pulse continue de grandir : découvrez les dernières nouvelles du club et les nouveautés de cette saison.\n\n## De nouveaux groupes, plus de monde\n\nFace à l''engouement grandissant pour nos activités, plusieurs nouveaux groupes ont été ouverts cette saison, aussi bien en fitness qu''en football et en basketball. Cela permet d''accueillir davantage de membres tout en conservant des effectifs raisonnables par groupe.\n\n## Une communauté qui grandit\n\nClub Pulse, c''est avant tout une équipe qui partage la même énergie. Chaque nouvelle saison est l''occasion de voir de nouveaux visages rejoindre le club et de resserrer les liens entre les membres déjà présents depuis plus longtemps.\n\n## Merci à tous les membres\n\nL''équipe du club tient à remercier chaleureusement l''ensemble des membres pour leur engagement et leur bonne humeur tout au long de l''année. C''est grâce à vous que le club continue d''avancer.',
      'hero-club.png', '2026-11-23 09:00:00', 'publique'),
  (5, 'Planning des entraînements du mois',
      'Les plannings de tous les groupes ont été mis à jour pour le mois à venir. Retrouvez ci-dessous les principales informations à connaître.\n\n## Des séances annulées à vérifier\n\nCertaines séances ont été annulées ce mois-ci, notamment en raison de l''indisponibilité ponctuelle de certains entraîneurs. Pensez à vérifier le statut de votre prochaine séance dans votre espace membre avant de vous déplacer.\n\n## Des changements de lieu possibles\n\nQuelques groupes verront leur lieu d''entraînement modifié temporairement. Ces changements sont indiqués directement dans le planning de votre groupe, consultable depuis votre tableau de bord.\n\n## Besoin d''un renseignement ?\n\nEn cas de doute sur un horaire, un lieu ou une annulation, n''hésitez pas à vous rapprocher directement de votre entraîneur, qui pourra vous confirmer les informations à jour.',
      'esprit-club.png', '2026-12-10 09:00:00', 'membres');
