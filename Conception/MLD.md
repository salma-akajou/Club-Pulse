# Modèle Logique de Données (MLD)

Convention : clé primaire en **gras**, clé étrangère précédée de `#`.

**ACTIVITE** (**id_activite**, nom, description, image, tarif_mensuel)

**GROUPE** (**id_groupe**, nom, #id_activite)
- `#id_activite` : non nul

**UTILISATEUR** (**id_utilisateur**, nom, prenom, email, telephone, mot_de_passe, role, est_actif, date_creation, #id_groupe, #id_demande)
- `#id_groupe` : nul ; renseigné uniquement si role = membre (référence facultative vers GROUPE)
- `#id_demande` : nul, unique ; renseigné uniquement si role = membre, référence vers DEMANDE_ADHESION

**DEMANDE_ADHESION** (**id_demande**, nom, prenom, email, telephone, mot_de_passe, statut, motif_refus, date_demande, date_traitement, #id_activite, #id_traitant)
- `#id_activite` : non nul
- `#id_traitant` : nul, référence vers UTILISATEUR (rôle administrateur)

**ENTRAINEMENT** (**id_entrainement**, date_seance, heure_debut, heure_fin, lieu, nom_entraineur, statut, #id_groupe)
- `#id_groupe` : non nul

**COTISATION** (**id_cotisation**, periode, montant, date_echeance, statut, date_paiement, #id_membre)
- `periode` : type Date, stockée comme le premier jour du mois concerné (ex. `2026-12-01` pour « Décembre 2026 »)
- Contrainte unique : (id_membre, periode)
- `#id_membre` : non nul, référence vers UTILISATEUR (rôle membre)

**ANNONCE** (**id_annonce**, titre, contenu, image, date_publication, visibilite)

## Règles de passage appliquées

- L'association **COMPORTE** est de type (0,n)–(1,1) : la clé primaire de l'entité côté (0,n) migre en clé étrangère, non nulle, dans l'entité côté (1,1). → `id_activite` migre dans `GROUPE`.
- L'association **PLANIFIE** suit le même principe : `id_groupe` migre dans `ENTRAINEMENT`, non nul.
- L'association **CONCERNE** suit le même principe : `id_activite` migre dans `DEMANDE_ADHESION`, non nul.
- L'association **APPARTIENT** est de type (0,1)–(0,n) : le côté UTILISATEUR a une cardinalité maximale de 1, c'est donc sa clé qui reçoit la clé étrangère : `id_groupe` migre dans `UTILISATEUR`, sous forme de clé étrangère **nullable** (seuls les membres ont un groupe).
- L'association **DOIT** est de type (0,n)–(1,1) : `id_membre` (UTILISATEUR) migre en clé étrangère non nulle dans `COTISATION`.
- L'association **TRAITE** est de type (0,n)–(0,1) : `id_traitant` (UTILISATEUR) migre dans `DEMANDE_ADHESION`, sous forme de clé étrangère nullable.
- L'association **CREE** est de type (0,1)–(0,1) : les deux côtés ont une cardinalité maximale de 1. Le compte utilisateur dépendant de la demande pour exister (et non l'inverse), c'est `UTILISATEUR` qui reçoit la clé étrangère : `id_demande` migre dans `UTILISATEUR`, nullable et **unique** (une demande ne peut créer qu'un seul compte). `UTILISATEUR.mot_de_passe` reprend la valeur de `DEMANDE_ADHESION.mot_de_passe` au moment de la création du compte.

Règles de gestion associées :
- `UTILISATEUR.id_groupe` et `UTILISATEUR.id_demande` ne sont renseignés que si `role` = membre ; `DEMANDE_ADHESION.id_traitant` doit référencer un utilisateur de rôle administrateur. Ces contrôles de cohérence sur le rôle ne peuvent pas être exprimés par une simple clé étrangère : ils devront être vérifiés au niveau de l'application.
- Lorsqu'une demande passe au statut « acceptée » ou « refusée », `id_traitant` et `date_traitement` deviennent obligatoires ; `motif_refus` est obligatoire uniquement en cas de refus et doit rester nul en cas d'acceptation.
- Le demandeur choisit son mot de passe dès l'envoi de la demande ; il peut se connecter avec ces identifiants pour consulter le statut de sa demande (en attente, refusée avec motif, ou acceptée), mais n'accède à l'espace membre qu'une fois celle-ci acceptée et son compte créé.
- Lorsqu'une cotisation passe au statut « payée », `date_paiement` devient obligatoire ; elle reste nulle tant que le statut est « non payée ».

## Correspondance avec les tables MySQL

Chaque entité ci-dessus correspondra à une table MySQL créée via un script SQL (phase suivante), avec les mêmes noms de champs et des contraintes `FOREIGN KEY`. L'`AUTO_INCREMENT` s'applique à toutes les tables, chacune ayant un identifiant simple (`ACTIVITE`, `GROUPE`, `UTILISATEUR`, `DEMANDE_ADHESION`, `ENTRAINEMENT`, `COTISATION`, `ANNONCE`).
