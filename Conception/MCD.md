# Modèle Conceptuel de Données (MCD) — Notation Merise

Ce document décrit les entités de l'application, leurs propriétés, ainsi que les associations entre elles et leurs cardinalités, en notation Merise, à partir du README de Club Pulse.

## Entités et identifiants

| Entité | Identifiant | Autres propriétés |
|---|---|---|
| ACTIVITE | id_activite | nom, description, image, tarif_mensuel |
| GROUPE | id_groupe | nom |
| UTILISATEUR | id_utilisateur | nom, prenom, email, telephone, mot_de_passe, role, est_actif, date_creation |
| DEMANDE_ADHESION | id_demande | nom, prenom, email, telephone, mot_de_passe, statut, motif_refus, date_demande, date_traitement |
| ENTRAINEMENT | id_entrainement | date_seance, heure_debut, heure_fin, lieu, nom_entraineur, statut |
| COTISATION | id_cotisation | periode, montant, date_echeance, statut, date_paiement |
| ANNONCE | id_annonce | titre, contenu, image, date_publication, visibilite |

## Associations et cardinalités

La cardinalité notée à côté d'une entité indique, pour une occurrence de cette entité, le nombre d'occurrences de l'autre entité auxquelles elle peut être liée par l'association.

| Association | Entité 1 (cardinalité) | Entité 2 (cardinalité) | Propriétés portées | Règle de gestion |
|---|---|---|---|---|
| COMPORTE | ACTIVITE (0,n) | GROUPE (1,1) | - | Une activité comporte 0 à n groupes ; un groupe appartient à exactement 1 activité. |
| APPARTIENT | UTILISATEUR (0,1) | GROUPE (0,n) | - | Un utilisateur appartient à 0 ou 1 groupe ; un groupe comporte 0 à n membres. Seuls les utilisateurs de rôle membre participent à cette association. |
| PLANIFIE | GROUPE (0,n) | ENTRAINEMENT (1,1) | - | Un groupe fait l'objet de 0 à n entraînements ; un entraînement concerne exactement 1 groupe. |
| DOIT | UTILISATEUR (0,n) | COTISATION (1,1) | - | Un utilisateur doit 0 à n cotisations ; une cotisation concerne exactement 1 membre. Seuls les utilisateurs de rôle membre participent à cette association. |
| CONCERNE | ACTIVITE (0,n) | DEMANDE_ADHESION (1,1) | - | Une activité est visée par 0 à n demandes d'adhésion ; une demande concerne exactement 1 activité. |
| TRAITE | UTILISATEUR (0,n) | DEMANDE_ADHESION (0,1) | - | Un utilisateur traite 0 à n demandes ; une demande est traitée par 0 ou 1 utilisateur (0 tant qu'elle est en attente). Le traitant doit avoir le rôle administrateur. |
| CREE | DEMANDE_ADHESION (0,1) | UTILISATEUR (0,1) | - | Une demande crée 0 ou 1 compte utilisateur ; un utilisateur provient de 0 ou 1 demande. Seuls les comptes membres proviennent d'une demande ; les comptes administrateurs n'en ont pas. Le mot de passe choisi lors de la demande est repris tel quel pour le compte créé. |

## Contraintes d'intégrité

- Un groupe appartient à une seule activité ; une activité peut comporter plusieurs groupes.
- L'association APPARTIENT n'est possible qu'avec un UTILISATEUR de rôle membre ; un membre appartient à un seul groupe, qui doit correspondre à l'activité retenue lors de son adhésion.
- Seul un utilisateur de rôle administrateur peut participer à l'association TRAITE ou être rattaché à une DEMANDE_ADHESION comme traitant.
- Statut « en attente » ⇒ traitant, date_traitement et motif_refus nuls. Statut « acceptée » ou « refusée » ⇒ traitant et date_traitement obligatoires. Statut « refusée » ⇒ motif_refus obligatoire ; statut « acceptée » ⇒ motif_refus nul.
- Une demande « acceptée » ne peut être à l'origine que d'un seul compte utilisateur (association CREE à cardinalité maximale 1 des deux côtés).
- Le demandeur choisit son mot de passe dès l'envoi de la demande ; il peut se connecter avec ces identifiants pour consulter le statut de sa demande, mais n'accède à l'espace membre qu'une fois celle-ci acceptée.
- Un compte désactivé ne peut plus se connecter ; ses données sont conservées.
- L'heure de fin d'un entraînement doit être postérieure à l'heure de début ; deux entraînements d'un même groupe ne peuvent pas se chevaucher.
- Une séance annulée reste identifiable dans le planning (statut « annulé », pas de suppression).
- Le tarif mensuel d'une activité doit être strictement positif.
- Le montant d'une cotisation est fixé, au moment de sa génération, d'après le tarif mensuel de l'activité du membre (via son groupe) ; il reste ensuite inchangé si ce tarif est modifié.
- Les cotisations d'un mois sont générées collectivement pour les membres actifs d'une activité ; seule l'affectation actuelle du membre à son groupe est prise en compte, sans historique des affectations passées.
- Une seule cotisation par couple (membre, mois) — l'association DOIT ne porte pas directement cette contrainte ; elle est garantie par une unicité au niveau de la table COTISATION.
- Statut « payée » ⇒ date_paiement obligatoire. Statut « non payée » ⇒ date_paiement nulle.
- Les annonces de visibilité « membres » ne sont accessibles qu'aux utilisateurs connectés et à l'administrateur.

## Schéma des associations (représentation textuelle)

```
ACTIVITE    (0,n) ──COMPORTE──── (1,1) GROUPE
GROUPE      (0,n) ──PLANIFIE──── (1,1) ENTRAINEMENT
UTILISATEUR (0,1) ──APPARTIENT── (0,n) GROUPE                            (membres uniquement)
UTILISATEUR (0,n) ──DOIT──────── (1,1) COTISATION                        (membres uniquement)
ACTIVITE    (0,n) ──CONCERNE──── (1,1) DEMANDE_ADHESION
UTILISATEUR (0,n) ──TRAITE────── (0,1) DEMANDE_ADHESION                  (administrateurs uniquement)
DEMANDE_ADHESION (0,1) ──CREE─── (0,1) UTILISATEUR                       (comptes membres uniquement)
```

ANNONCE ne porte aucune association avec les autres entités : elle est publiée et consultée sans dépendance structurelle au reste du modèle.
