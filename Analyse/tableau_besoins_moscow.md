# Tableau des besoins — Méthode MoSCoW

Ce tableau recense, pour chaque acteur (Visiteur, Membre, Administrateur), les besoins fonctionnels de l'application, priorisés selon la méthode **MoSCoW** :

- **Must have** : indispensable, le projet ne fonctionne pas sans.
- **Should have** : important, mais le projet peut fonctionner sans dans un premier temps.
- **Could have** : confort, amélioration de l'expérience utilisateur.
- **Won't have** : hors périmètre pour cette version du projet.

## Visiteur

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Consulter la page d'accueil | Must have |
| Consulter la liste des activités sportives | Must have |
| Consulter le détail d'une activité | Must have |
| Consulter les annonces publiques | Must have |
| Consulter le détail d'une annonce publique | Should have |
| Consulter la section « À propos » sur la page d'accueil | Could have |
| Envoyer une demande d'adhésion | Must have |
| Accéder à la page de connexion | Must have |
| Consulter le statut de sa demande d'adhésion (en se connectant avec l'e-mail et le mot de passe choisis) | Must have |

## Membre

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Se connecter | Must have |
| Consulter un tableau de bord personnel | Should have |
| Consulter son activité et son groupe | Must have |
| Consulter le planning des entraînements de son groupe | Must have |
| Identifier les séances annulées | Must have |
| Consulter ses cotisations et leur statut | Must have |
| Lire les annonces publiques et les annonces réservées aux membres | Must have |
| Consulter le détail d'une annonce | Should have |
| Modifier ses informations personnelles et son mot de passe | Could have |
| Se déconnecter | Must have |

## Administrateur

| Besoin / Fonctionnalité | Priorité |
|---|---|
| Se connecter | Must have |
| Consulter un tableau de bord (membres actifs, groupes, demandes en attente, cotisations non payées) | Should have |
| Consulter la liste des demandes d'adhésion | Must have |
| Consulter le détail d'une demande d'adhésion | Must have |
| Accepter une demande d'adhésion | Must have |
| Refuser une demande d'adhésion avec un motif | Must have |
| Créer le compte d'un membre après acceptation de sa demande | Must have |
| Affecter un membre à un groupe | Must have |
| Consulter et modifier les informations d'un membre | Must have |
| Activer ou désactiver un compte membre | Must have |
| Ajouter une activité sportive | Must have |
| Modifier une activité sportive | Should have |
| Supprimer une activité sportive inutilisée | Could have |
| Créer un groupe rattaché à une activité | Must have |
| Modifier un groupe | Should have |
| Supprimer un groupe inutilisé | Could have |
| Consulter le détail d'un groupe (membres affectés) | Must have |
| Consulter le planning des entraînements | Must have |
| Ajouter un entraînement | Must have |
| Modifier un entraînement | Should have |
| Annuler un entraînement | Must have |
| Consulter les cotisations dues et réglées | Must have |
| Définir un tarif mensuel pour chaque activité | Must have |
| Générer les cotisations du mois pour les membres actifs d'une activité | Must have |
| Enregistrer le paiement d'une cotisation | Must have |
| Supprimer une cotisation | Could have |
| Publier une annonce | Must have |
| Modifier une annonce | Should have |
| Supprimer une annonce | Could have |
| Se déconnecter | Must have |

## Hors périmètre (Won't have)

| Besoin écarté | Raison |
|---|---|
| Paiement en ligne des cotisations | Les règlements sont effectués au club puis simplement enregistrés par l'administrateur |
| Espace de connexion dédié aux entraîneurs | Le nom de l'entraîneur est renseigné comme simple champ texte dans la séance |
| Paiement partiel d'une cotisation | Une cotisation est réglée en une seule fois |
| Affectation d'un membre à plusieurs groupes à la fois | Un membre appartient à un seul groupe pour cette version |
| Création de compte automatique à l'envoi d'une demande d'adhésion | Le compte n'est créé qu'après acceptation de la demande par l'administrateur, pas à l'envoi |

## Règles de gestion associées

- Une demande d'adhésion ne crée pas automatiquement un compte à l'envoi ; seul l'administrateur peut l'accepter ou la refuser.
- Le demandeur choisit son mot de passe dès l'envoi de la demande ; il peut se connecter avec ces identifiants pour consulter le statut de sa demande, mais n'accède à l'espace membre qu'une fois celle-ci acceptée.
- Un motif est obligatoire en cas de refus d'une demande.
- Une demande acceptée ne peut être utilisée qu'une seule fois pour créer un compte.
- Chaque compte possède une adresse e-mail unique.
- Un compte désactivé ne peut plus se connecter ; ses données sont conservées.
- Un membre appartient à un seul groupe ; un groupe appartient à une seule activité sportive.
- Une activité peut comporter plusieurs groupes.
- Le groupe affecté au membre doit correspondre à l'activité retenue pour son adhésion.
- Seul l'administrateur peut modifier les affectations de groupe.
- Un membre consulte uniquement le planning de son groupe et ses propres cotisations.
- Chaque entraînement concerne un seul groupe ; l'heure de fin doit être postérieure à l'heure de début.
- Deux entraînements d'un même groupe ne peuvent pas se chevaucher.
- Une séance annulée reste identifiable dans le planning.
- Le tarif mensuel d'une activité doit être strictement positif ; le montant d'une cotisation reprend ce tarif au moment de sa génération et reste ensuite inchangé si le tarif est modifié.
- La génération des cotisations d'un mois ne concerne que les membres actifs du groupe appartenant à l'activité choisie.
- Une même cotisation ne peut pas être générée plusieurs fois pour un même membre et un même mois.
- Une cotisation payée possède une date de paiement ; une cotisation non payée n'en possède pas.
- Une activité liée à des groupes ne peut pas être supprimée ; un groupe contenant des membres ou des entraînements ne peut pas être supprimé.
- Les annonces réservées aux membres ne sont pas accessibles aux visiteurs.
- Les pages d'administration sont réservées à l'administrateur.
