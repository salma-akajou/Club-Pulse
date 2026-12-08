# Dictionnaire des données

Ce dictionnaire décrit, pour chaque entité de l'application (Activité, Groupe, Utilisateur, Demande d'adhésion, Entraînement, Cotisation, Annonce), la liste des champs avec leur type, leur taille, leurs contraintes et leur description.

## ACTIVITE

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_activite | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'activité sportive |
| nom | Texte | 100 | Non nul | Nom de l'activité (ex. « Fitness », « Football ») |
| description | Texte long | - | Non nul | Présentation de l'activité |
| image | Texte | 255 | Non nul | Chemin de l'image de présentation |
| tarif_mensuel | Décimal | - | Non nul, > 0 | Tarif mensuel appliqué aux cotisations générées pour cette activité |

## GROUPE

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_groupe | Entier | - | Clé primaire, auto-incrément | Identifiant unique du groupe |
| nom | Texte | 50 | Non nul | Nom du groupe (ex. « Fitness débutants ») |
| id_activite | Entier | - | Clé étrangère → ACTIVITE, non nul | Activité à laquelle appartient le groupe |

## UTILISATEUR

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_utilisateur | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'utilisateur |
| nom | Texte | 50 | Non nul | Nom de l'utilisateur |
| prenom | Texte | 50 | Non nul | Prénom de l'utilisateur |
| email | Texte | 100 | Non nul, unique | Adresse e-mail, utilisée pour la connexion |
| telephone | Texte | 20 | Non nul | Numéro de téléphone |
| mot_de_passe | Texte | 255 | Non nul | Mot de passe haché |
| role | Enuméré | - | Non nul (administrateur / membre) | Rôle de l'utilisateur dans l'application |
| est_actif | Booléen | - | Non nul, vrai par défaut | Indique si le compte est actif ou désactivé |
| date_creation | Date/heure | - | Non nul | Date de création du compte |
| id_groupe | Entier | - | Clé étrangère → GROUPE, nul | Groupe du membre |
| id_demande | Entier | - | Clé étrangère → DEMANDE_ADHESION, nul, unique | Demande d'adhésion à l'origine du compte |

Règles de gestion :
- id_groupe et id_demande ne sont renseignés que pour les utilisateurs de rôle membre ; un compte administrateur n'a ni groupe, ni demande d'origine.
- id_demande référence une demande au statut « acceptée » ; une même demande ne peut être rattachée qu'à un seul compte.
- Lors de l'acceptation d'une demande, mot_de_passe reprend la valeur saisie par le demandeur dans DEMANDE_ADHESION.mot_de_passe.

## DEMANDE_ADHESION

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_demande | Entier | - | Clé primaire, auto-incrément | Identifiant unique de la demande |
| nom | Texte | 50 | Non nul | Nom du demandeur |
| prenom | Texte | 50 | Non nul | Prénom du demandeur |
| email | Texte | 100 | Non nul | Adresse e-mail du demandeur |
| telephone | Texte | 20 | Non nul | Numéro de téléphone du demandeur |
| mot_de_passe | Texte | 255 | Non nul, au moins 8 caractères | Mot de passe haché, choisi par le demandeur |
| statut | Enuméré | - | Non nul (en attente / acceptée / refusée) | Statut de traitement de la demande |
| motif_refus | Texte long | - | Nul | Motif renseigné par l'administrateur en cas de refus |
| date_demande | Date/heure | - | Non nul | Date d'envoi de la demande |
| date_traitement | Date/heure | - | Nul | Date d'acceptation ou de refus |
| id_activite | Entier | - | Clé étrangère → ACTIVITE, non nul | Activité souhaitée par le demandeur |
| id_traitant | Entier | - | Clé étrangère → UTILISATEUR, nul | Administrateur ayant traité la demande |

Règles de gestion :
- Statut « en attente » : id_traitant, date_traitement et motif_refus doivent être nuls.
- Statut « acceptée » ou « refusée » : id_traitant et date_traitement sont obligatoires.
- Statut « refusée » : motif_refus est obligatoire. Statut « acceptée » : motif_refus doit être nul.
- Une demande « acceptée » ne peut servir qu'une seule fois à créer un compte membre.
- Le demandeur peut se connecter avec l'e-mail et le mot de passe choisis lors de l'envoi pour consulter le statut de sa demande (en attente, refusée avec motif, ou acceptée) ; il n'accède à l'espace membre qu'une fois celle-ci acceptée.

## ENTRAINEMENT

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_entrainement | Entier | - | Clé primaire, auto-incrément | Identifiant unique de la séance |
| date_seance | Date | - | Non nul | Date de l'entraînement |
| heure_debut | Heure | - | Non nul | Heure de début |
| heure_fin | Heure | - | Non nul, > heure_debut | Heure de fin |
| lieu | Texte | 100 | Non nul | Lieu de la séance |
| nom_entraineur | Texte | 100 | Non nul | Nom de l'entraîneur en charge de la séance |
| statut | Enuméré | - | Non nul (prévu / annulé) | Statut de l'entraînement |
| id_groupe | Entier | - | Clé étrangère → GROUPE, non nul | Groupe concerné par l'entraînement |

Règle de gestion : deux entraînements d'un même groupe ne peuvent pas se chevaucher (mêmes date et créneau horaire).

## COTISATION

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_cotisation | Entier | - | Clé primaire, auto-incrément | Identifiant unique de la cotisation |
| periode | Date | - | Non nul | Mois concerné, stocké comme le premier jour du mois (ex. `2026-12-01` pour « Décembre 2026 ») |
| montant | Décimal | - | Non nul, > 0 | Montant dû, en euros — repris du tarif mensuel de l'activité au moment de la génération |
| date_echeance | Date | - | Non nul | Date limite de règlement |
| statut | Enuméré | - | Non nul (non payée / payée) | Statut de règlement |
| date_paiement | Date | - | Nul ; obligatoire si statut = payée, sinon nul | Date d'enregistrement du paiement |
| id_membre | Entier | - | Clé étrangère → UTILISATEUR, non nul | Membre concerné par la cotisation |

Contrainte d'unicité : le couple (id_membre, periode) doit être unique (une seule cotisation par membre et par mois).

Règles de gestion :
- Les cotisations d'un mois sont générées collectivement : l'administrateur choisit une activité, un mois et une échéance ; une cotisation est créée pour chaque membre actif dont le groupe appartient à cette activité et qui n'en possède pas déjà une pour ce mois.
- Le montant est fixé au tarif mensuel de l'activité au moment de la génération ; il reste inchangé si le tarif est modifié ensuite.

## ANNONCE

| Champ | Type | Taille | Contraintes | Description |
|---|---|---|---|---|
| id_annonce | Entier | - | Clé primaire, auto-incrément | Identifiant unique de l'annonce |
| titre | Texte | 150 | Non nul | Titre de l'annonce |
| contenu | Texte long | - | Non nul | Contenu de l'annonce |
| image | Texte | 255 | Non nul | Chemin de la photo illustrant l'annonce |
| date_publication | Date/heure | - | Non nul | Date de publication |
| visibilite | Enuméré | - | Non nul (publique / membres) | Public pouvant consulter l'annonce |
