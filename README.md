# Club Pulse

Club Pulse est une application web dédiée à l’organisation d’un club sportif.

Elle permet de recevoir des demandes d’adhésion, de répartir les membres par groupe, de planifier les entraînements, de suivre les cotisations et de publier des annonces.

Un espace personnel permet aux membres de consulter les informations de leur groupe, leurs entraînements et leurs cotisations. Un espace d’administration centralise la gestion du club.

## Objectifs du projet

- Présenter le club et ses activités sportives.
- Faciliter les demandes d’adhésion.
- Organiser les membres par groupe.
- Centraliser le planning des entraînements.
- Assurer le suivi des cotisations.
- Communiquer les informations du club à travers des annonces.

## Technologies prévues

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Personnalisation de l’interface |
| Bootstrap | Mise en page responsive et composants |
| JavaScript | Interactions et formulaires dynamiques |
| PHP | Traitements côté serveur |
| MySQL | Stockage des données |
| PDO | Accès à la base de données |

L’application sera organisée selon une architecture **MVC (Modèle - Vue - Contrôleur)**.

## Profils utilisateurs

### Visiteur

Le visiteur peut :

- Consulter la page d’accueil.
- Découvrir le club et son fonctionnement.
- Consulter les activités sportives proposées.
- Lire les annonces publiques.
- Envoyer une demande d’adhésion.
- Accéder à la page de connexion.

### Membre connecté

En complément des fonctionnalités publiques, le membre peut :

- Consulter un tableau de bord personnel.
- Consulter son activité et son groupe.
- Consulter le planning des entraînements de son groupe.
- Identifier les séances annulées.
- Consulter ses cotisations et leur statut.
- Lire les annonces réservées aux membres.
- Modifier ses informations personnelles et son mot de passe.
- Se déconnecter.

### Administrateur

L’administrateur peut :

- Consulter un tableau de bord.
- Consulter les demandes d’adhésion.
- Accepter ou refuser une demande.
- Renseigner un motif en cas de refus.
- Accepter une demande, ce qui crée automatiquement le compte du membre et l’affecte à un groupe.
- Consulter et modifier les informations des membres.
- Activer ou désactiver les comptes.
- Affecter les membres à un groupe.
- Gérer les activités sportives.
- Gérer les groupes.
- Ajouter, modifier et annuler des entraînements.
- Définir le tarif mensuel de chaque activité.
- Générer les cotisations du mois pour les membres actifs d’une activité.
- Enregistrer le paiement des cotisations.
- Publier, modifier et supprimer des annonces.
- Se déconnecter.

## Fonctionnalités principales

### Présentation des activités sportives

Les visiteurs peuvent découvrir les activités proposées par le club.

Chaque activité comporte :

- Un nom.
- Une description.
- Une image de présentation.

Exemples d’activités : fitness, football et basketball.

L’administrateur définit en plus un tarif mensuel par activité, non affiché côté visiteur, qui sert de base aux cotisations générées pour ses membres.

Une activité peut être organisée en plusieurs groupes, par exemple **Fitness débutants** et **Fitness intermédiaires**.

### Demandes d’adhésion

Le visiteur remplit un formulaire contenant :

- Son nom.
- Son prénom.
- Son adresse e-mail.
- Son numéro de téléphone.
- L’activité souhaitée.
- Un mot de passe (au moins 8 caractères) et sa confirmation.

La demande est ensuite examinée par l’administrateur.

| Statut | Signification |
|---|---|
| En attente | La demande attend la vérification de l’administrateur. |
| Acceptée | La demande est acceptée ; le compte du membre est créé automatiquement et affecté à un groupe. |
| Refusée | La demande n’est pas acceptée ; un motif de refus est enregistré. |

L’envoi d’une demande ne crée pas automatiquement un compte.

Pour connaître l’état de sa demande, le demandeur se connecte avec l’e-mail et le mot de passe choisis lors de l’envoi, sur la même page de connexion que les membres et l’administrateur :

| Statut de la demande | Ce qui s’affiche après la connexion |
|---|---|
| En attente | Un message indiquant que la demande est en cours de traitement. |
| Refusée | Un message indiquant le refus, avec le motif complet renseigné par l’administrateur. |
| Acceptée | L’accès direct à l’espace membre et à son tableau de bord. |

Après l’envoi du formulaire, un message invite le demandeur à se connecter avec ces identifiants pour suivre l’état de sa demande.

Après acceptation, le compte du membre est créé automatiquement avec l’e-mail et le mot de passe renseignés dans la demande, et affecté à un groupe de l’activité retenue. Le membre se connecte ensuite avec ces identifiants.

### Membres et groupes

L’administrateur répartit les membres dans des groupes rattachés à une activité sportive.

Chaque groupe comporte :

- Un nom.
- Une activité sportive.
- Une liste de membres.

Un membre appartient à un seul groupe. Une activité peut comporter plusieurs groupes et chaque groupe peut accueillir plusieurs membres.

Le membre consulte les informations de son groupe depuis son espace personnel. Son affectation est gérée uniquement par l’administrateur.

La désactivation d’un compte bloque la connexion tout en conservant les données du membre.

### Planning des entraînements

L’administrateur organise les entraînements de chaque groupe.

Chaque séance comporte :

- Le groupe concerné.
- La date.
- L’heure de début.
- L’heure de fin.
- Le lieu.
- Le nom de l’entraîneur.
- Le statut de la séance.

| Statut | Signification |
|---|---|
| Prévu | L’entraînement est programmé. |
| Annulé | L’entraînement n’aura pas lieu et reste identifiable dans le planning. |

Le membre consulte uniquement les entraînements de son groupe.

Le nom de l’entraîneur est renseigné dans la séance. Aucun espace de connexion spécifique aux entraîneurs n’est prévu.

### Suivi des cotisations

Chaque activité possède un tarif mensuel. L’administrateur choisit une activité, un mois et une échéance : une cotisation est alors générée pour chaque membre actif d’un groupe de cette activité qui n’en possède pas déjà une pour ce mois, avec pour montant le tarif mensuel de l’activité.

Chaque cotisation comporte :

- Le membre concerné.
- La période concernée (le mois).
- Le montant, repris du tarif mensuel de l’activité au moment de la génération.
- La date d’échéance.
- Le statut.
- La date de paiement lorsque le règlement est enregistré.

| Statut | Signification |
|---|---|
| Non payée | Le paiement n’a pas encore été enregistré. |
| Payée | Le règlement a été enregistré par l’administrateur. |

Le membre retrouve ses cotisations dans une page dédiée.

Les règlements sont effectués au club, puis enregistrés par l’administrateur. **Aucun paiement en ligne n’est proposé.**

Une cotisation est réglée en une seule fois. Les paiements partiels ne sont pas gérés.

### Annonces

L’administrateur publie des annonces pour communiquer les informations du club.

Chaque annonce comporte :

- Un titre.
- Un contenu.
- Une photo.
- Une date de publication.
- Une visibilité.

| Visibilité | Accès |
|---|---|
| Publique | Visible par les visiteurs et les membres. |
| Membres | Visible uniquement par les membres connectés et l’administrateur. |

Les annonces peuvent présenter un événement, une information pratique ou une modification de l’organisation du club.

### Administration

Le tableau de bord présente notamment :

- Le nombre de membres actifs.
- Le nombre de groupes.
- Le nombre de demandes d’adhésion en attente.
- Le nombre de cotisations non payées.

L’administrateur dispose de pages dédiées à la gestion des demandes d’adhésion, des membres, des activités, des groupes, des entraînements, des cotisations et des annonces.

## Pages de l’application

### Partie publique

| Page | Contenu |
|---|---|
| Accueil | Présentation du club, aperçu des activités, dernières annonces publiques et accès à la demande d’adhésion |
| Les activités | Liste des activités sportives proposées |
| Détail d’une activité | Présentation de l’activité et accès à la demande d’adhésion |
| Annonces publiques | Liste des annonces accessibles aux visiteurs |
| Détail d’une annonce | Lecture du contenu d’une annonce publique |
| Demande d’adhésion | Formulaire pour demander à rejoindre le club |
| Connexion | Authentification des membres et de l’administrateur, et consultation du statut d’une demande d’adhésion |

La section « À propos », accessible depuis le menu, présente le club et son fonctionnement directement sur la page d’accueil.

### Espace membre

| Page | Contenu |
|---|---|
| Tableau de bord | Résumé du groupe, prochains entraînements, cotisations non payées et dernières annonces |
| Mon groupe | Activité et informations du groupe du membre |
| Mes entraînements | Planning du groupe avec les dates, horaires, lieux, entraîneurs et statuts |
| Mes cotisations | Liste des cotisations, échéances, statuts et dates de paiement |
| Annonces | Annonces publiques et annonces réservées aux membres |
| Détail d’une annonce | Lecture d’une annonce accessible au membre |
| Mon profil | Modification des informations personnelles et du mot de passe |

### Espace administrateur

| Page | Contenu |
|---|---|
| Tableau de bord | Indicateurs et dernières demandes d’adhésion en attente |
| Demandes d’adhésion | Liste des demandes et filtres par statut |
| Détail d’une demande | Consultation, acceptation avec attribution d’un groupe, ou refus avec motif |
| Gestion des membres | Consultation, modification, activation et désactivation des comptes |
| Modification d’un membre | Informations personnelles et affectation à un groupe |
| Gestion des activités | Ajout, modification et suppression des activités inutilisées |
| Gestion des groupes | Création, modification et suppression des groupes inutilisés |
| Détail d’un groupe | Informations du groupe et liste de ses membres |
| Gestion des entraînements | Consultation du planning, ajout, modification et annulation des séances |
| Gestion des cotisations | Consultation des cotisations dues et des règlements enregistrés |
| Génération des cotisations du mois | Choix d’une activité, d’un mois et d’une échéance ; création d’une cotisation pour chaque membre actif concerné qui n’en possède pas déjà une |
| Enregistrement d’un paiement | Passage de la cotisation au statut payé et saisie de la date de paiement |
| Gestion des annonces | Création, modification et suppression des annonces |

Une seule page de connexion est prévue. Après authentification, chaque utilisateur est dirigé vers l’espace correspondant à son rôle.

Les formulaires de modification reprennent les formulaires d’ajout avec les informations préremplies.

## Règles de fonctionnement

- Une demande d’adhésion ne crée pas automatiquement un compte.
- Le demandeur choisit son mot de passe dès l’envoi de la demande ; il peut se connecter avec ces identifiants pour consulter le statut de sa demande, mais n’accède à l’espace membre qu’une fois celle-ci acceptée.
- Seul l’administrateur peut accepter ou refuser une demande.
- Un motif est obligatoire en cas de refus.
- Une demande acceptée ne peut être utilisée qu’une seule fois pour créer un compte.
- Chaque compte possède une adresse e-mail unique.
- Un compte désactivé ne peut plus se connecter ; ses données sont conservées.
- Un membre appartient à un seul groupe.
- Un groupe appartient à une seule activité sportive.
- Une activité peut comporter plusieurs groupes.
- Le groupe affecté au membre doit correspondre à l’activité retenue pour son adhésion.
- Seul l’administrateur peut modifier les affectations.
- Un membre consulte uniquement le planning de son groupe et ses propres cotisations.
- Chaque entraînement concerne un seul groupe.
- L’heure de fin d’une séance doit être postérieure à l’heure de début.
- Deux entraînements d’un même groupe ne peuvent pas se chevaucher.
- Une séance annulée reste identifiable dans le planning.
- Le tarif mensuel d’une activité doit être strictement positif.
- Le montant d’une cotisation est fixé au tarif mensuel de l’activité au moment de sa génération et reste inchangé si ce tarif est modifié ensuite.
- Les cotisations d’un mois sont générées collectivement pour les membres actifs d’une activité.
- Une cotisation est réglée en une seule fois.
- Une même cotisation ne peut pas être générée plusieurs fois pour un même membre et un même mois.
- Une cotisation payée possède une date de paiement.
- Une cotisation non payée ne possède pas de date de paiement.
- Une cotisation non payée dont l’échéance est dépassée peut être signalée comme étant en retard.
- Une activité liée à des groupes ne peut pas être supprimée.
- Un groupe contenant des membres ou des entraînements ne peut pas être supprimé.
- Les annonces réservées aux membres ne sont pas accessibles aux visiteurs.
- Les pages d’administration sont réservées à l’administrateur.

## Interface et sécurité prévues

- Interface responsive adaptée aux ordinateurs, tablettes et téléphones.
- Navigation et formulaires cohérents entre les pages.
- Validation des données côté client et côté serveur.
- Stockage sécurisé des mots de passe par hachage.
- Requêtes préparées avec PDO.
- Contrôle des rôles et des droits d’accès.
- Vérification de l’appartenance des données au membre connecté.
- Protection des formulaires contre les requêtes non autorisées (CSRF).
- Échappement des contenus affichés pour prévenir les injections de scripts (XSS).
- Vérification du type et de la taille des images envoyées par l’administrateur.

## Exemple de parcours utilisateur

1. Lina découvre le club et consulte l’activité Fitness.
2. Elle remplit une demande d’adhésion avec un mot de passe de son choix.
3. L’administrateur examine et accepte sa demande.
4. Son compte est créé automatiquement et affecté au groupe Fitness débutants.
5. Lina se connecte avec son e-mail et son mot de passe, puis consulte les entraînements de son groupe.
6. L’administrateur génère les cotisations du mois pour l’activité Fitness ; Lina reçoit la sienne avec son échéance.
7. Lina règle sa cotisation au club.
8. L’administrateur enregistre le paiement.
9. Lina retrouve sa cotisation marquée comme payée.
10. Elle consulte les annonces publiées pour les membres.

## Méthodologie de travail

Le projet est développé en suivant les phases ci-dessous, dans l’ordre. Chaque phase produit un ou plusieurs livrables, rangés dans le dossier correspondant.

| Phase | Livrable | Dossier | Statut |
|---|---|---|---|
| 1. Analyse des besoins | Tableau des besoins priorisés selon la méthode MoSCoW | `Analyse/` | Fait |
| 2. Conception des données | Dictionnaire des données, MCD et MLD en notation Merise | `Conception/` | Fait |
| 3. Maquettage | Maquettes des pages principales et versions statiques HTML/CSS/Bootstrap | `Maquettes/` et `Conception/maquettes/` | À faire |
| 4. Création de la base de données | Scripts SQL de création des tables et d’insertion des données de test à partir du MLD | `app/base_de_donnees/` | À faire |
| 5. Développement | Code PHP MVC, accès aux données avec PDO et vues HTML/CSS/Bootstrap/JavaScript | `app/` | À faire |
| 6. Tests | Scénarios de test manuels et vérification des règles de gestion | `Tests/` | À faire |
| 7. Déploiement | Procédure de mise en ligne et plan de retour arrière | `Deploiement/` | À faire |
| 8. Documentation et soutenance | Support de présentation finale | `Documentation/` | À faire |

Chaque phase s’appuie sur la précédente :

- Le MLD sert de base aux scripts SQL.
- Le dictionnaire des données encadre les champs et la validation des formulaires.
- Les maquettes définissent la structure et la navigation des pages.
- Les règles de gestion servent de référence aux scénarios de test.

## Structure du projet

```text
Club-Pulse/
├── Analyse/
│   └── tableau_besoins_moscow.md
│
├── Maquettes/
│   ├── public/
│   ├── membre/
│   └── admin/
│
├── Conception/
│   ├── dictionnaire_donnees.md
│   ├── MCD.md
│   ├── MLD.md
│   └── maquettes/
│       ├── public/
│       ├── membre/
│       ├── admin/
│       └── assets/
│
├── app/
│   ├── base_de_donnees/
│   │   ├── script_creation.sql
│   │   └── script_insertion.sql
│   ├── config/
│   │   └── connexion.php
│   ├── controleurs/
│   ├── modeles/
│   ├── layouts/
│   ├── assets/
│   └── vues/
│       ├── public/
│       ├── membre/
│       └── admin/
│
├── Tests/
│   └── scenarios_de_test.md
│
├── Deploiement/
│   ├── procedure_deploiement.md
│   └── plan_rollback.md
│
├── Documentation/
│   └── presentation_soutenance.pptx
│
└── README.md
```

- **Analyse/** : besoins fonctionnels priorisés.
- **Maquettes/** : images des maquettes.
- **Conception/** : dictionnaire des données, MCD, MLD et maquettes statiques.
- **app/** : code source de l’application et scripts SQL.
- **Tests/** : scénarios de test et vérification des fonctionnalités.
- **Deploiement/** : procédures de mise en ligne et de retour arrière.
- **Documentation/** : support de présentation du projet.

## État du projet

Les fonctionnalités présentées dans ce document constituent le périmètre prévu de l’application.

L’analyse détaillée, la conception des données, les maquettes, le développement, les tests et le déploiement restent à réaliser. Les statuts seront actualisés au fur et à mesure de l’avancement.