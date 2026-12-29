# Scénarios de test manuels

Ce document liste les scénarios de test de l'application Club-Pulse, organisés par acteur et par fonctionnalité, ainsi que les règles de gestion définies en phase 1 (`Analyse/tableau_besoins_moscow.md`) et dans le README (section « Règles de fonctionnement »).

Chaque ligne se teste à la main dans le navigateur : on suit les étapes, on compare avec le résultat attendu, et on note OK ou KO dans la colonne Statut.

- **OK** : testé, fonctionne comme attendu.
- **KO** : testé et problème constaté.

---

## 1. Visiteur (non connecté)

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| V1 | Consulter la page d'accueil | Aller sur `accueil.php` | La présentation du club et les dernières annonces publiques s'affichent | OK |
| V2 | Consulter la liste des activités | Aller sur « Les activités » | Fitness, Football et Basketball s'affichent avec leur tarif mensuel | OK |
| V3 | Consulter le détail d'une activité | Ouvrir une activité depuis la liste | Description complète de l'activité et bouton vers la demande d'adhésion | OK |
| V4 | Consulter les annonces publiques | Aller sur « Annonces » | Seules les annonces de visibilité « publique » s'affichent | OK |
| V5 | Consulter le détail d'une annonce réservée aux membres | Modifier l'URL pour ouvrir une annonce « membres » sans être connecté | Accès refusé (redirection) | OK |
| V6 | Accès refusé aux pages réservées | Essayer d'ouvrir une URL `membre/...` ou `admin/...` sans être connecté | Redirection vers `connexion.php` | OK |
| V7 | Envoyer une demande d'adhésion | Depuis une activité, remplir le formulaire avec un mot de passe de 8 caractères ou plus | Demande enregistrée avec le statut « en attente », redirection vers le suivi de la demande | OK |
| V8 | Envoyer une demande avec un e-mail déjà utilisé par un compte | Saisir l'e-mail d'un membre ou de l'administrateur existant | Message d'erreur, aucune demande créée | OK |
| V9 | Envoyer une demande avec un mot de passe trop court | Mot de passe de moins de 8 caractères | Message d'erreur, aucune demande créée | OK |
| V10 | Envoyer une demande avec une confirmation différente | Mot de passe et confirmation différents | Message d'erreur, aucune demande créée | OK |
| V11 | Suivre le statut de sa demande | Se connecter avec l'e-mail et le mot de passe choisis lors d'une demande encore en attente | Statut de la demande affiché (« en attente », « acceptée » ou « refusée ») | OK |
| V12 | Se connecter (membre) | E-mail + mot de passe corrects d'un compte membre | Connexion réussie, redirection vers le tableau de bord membre | OK |
| V13 | Se connecter (administrateur) | E-mail + mot de passe corrects du compte administrateur | Connexion réussie, redirection vers le tableau de bord admin | OK |
| V14 | Se connecter avec un mauvais mot de passe | E-mail correct, mot de passe faux | Message « Adresse e-mail ou mot de passe incorrect », pas de connexion | OK |
| V15 | Se connecter avec un e-mail inconnu | E-mail qui n'existe dans aucun compte ni demande | Même message d'erreur générique (pas d'indice sur l'existence du compte) | OK |
| V16 | Se connecter à un compte désactivé | E-mail + mot de passe corrects d'un compte désactivé par l'administrateur | Message « Ce compte a été désactivé », pas de connexion | OK |

## 2. Membre connecté

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| M1 | Tableau de bord | Se connecter en membre | Affiche le groupe, les prochains entraînements, les cotisations non payées et les dernières annonces | OK |
| M2 | Consulter mon groupe | Aller sur « Mon groupe » | Nom du groupe et de l'activité pratiquée | OK |
| M3 | Consulter mes entraînements | Aller sur « Mes entraînements » | Planning du groupe, du plus proche au plus lointain, avec statut (prévu/annulé) | OK |
| M4 | Filtrer mes entraînements | Choisir une période ou un statut dans les filtres | Seules les séances correspondantes s'affichent | OK |
| M5 | Consulter mes cotisations | Aller sur « Mes cotisations » | Liste des cotisations avec période, montant, échéance et statut | OK |
| M6 | Consulter les annonces | Aller sur « Annonces » | Annonces publiques et réservées aux membres s'affichent toutes les deux | OK |
| M7 | Modifier mes coordonnées | « Mon profil », changer le téléphone, enregistrer | Modification enregistrée, message de confirmation | OK |
| M8 | Modifier mes coordonnées avec un e-mail déjà utilisé | Saisir l'e-mail d'un autre compte existant | Message d'erreur, aucune modification enregistrée | OK |
| M9 | Changer mon mot de passe | « Mon profil », mot de passe actuel correct + nouveau mot de passe (8 caractères ou plus) confirmé | Mot de passe modifié, message de confirmation | OK |
| M10 | Changer mon mot de passe avec le mauvais mot de passe actuel | Mot de passe actuel incorrect | Message d'erreur, mot de passe non modifié | OK |
| M11 | Changer mon mot de passe avec une confirmation différente | Nouveau mot de passe et confirmation différents | Message d'erreur, mot de passe non modifié | OK |
| M12 | Accès admin refusé à un membre | Un membre essaie d'ouvrir une page `admin/...` | Redirection vers son propre tableau de bord | OK |

## 3. Administrateur

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| A1 | Tableau de bord | Se connecter en administrateur | Affiche les indicateurs du club et les dernières demandes d'adhésion en attente | OK |
| A2 | Consulter les demandes d'adhésion | Aller sur « Demandes d'adhésion » | Liste de toutes les demandes avec filtres par statut, la plus récente en premier | OK |
| A3 | Accepter une demande | Ouvrir une demande « en attente », choisir un groupe, valider | Demande passe à « acceptée », compte membre créé et affecté au groupe choisi | OK |
| A4 | Refuser une demande sans motif | Ouvrir une demande « en attente », cliquer sur « Refuser » sans remplir le motif | Message d'erreur, demande non modifiée | OK |
| A5 | Refuser une demande avec motif | Même demande, remplir le motif, valider | Demande passe à « refusée », motif affiché sur la demande | OK |
| A6 | Gestion des membres | Aller sur « Gestion des membres » | Liste de tous les membres, le plus récemment créé en premier | OK |
| A7 | Modifier un membre | Modifier les coordonnées et le groupe d'affectation d'un membre | Modification enregistrée, message de confirmation | OK |
| A8 | Modifier le groupe d'un membre vers une autre activité | Essayer d'affecter un groupe d'une activité différente de celle du membre | Message d'erreur, affectation non modifiée | OK |
| A9 | Activer / désactiver un membre | Cliquer sur le bouton d'activation depuis la liste des membres | Statut basculé, message de confirmation | OK |
| A10 | Ajouter une activité | « Gestion des activités » → « Ajouter une activité », remplir le formulaire avec une photo | Activité créée, visible en premier dans la liste | OK |
| A11 | Ajouter une activité avec un tarif négatif ou nul | Tarif mensuel à 0 ou négatif | Message d'erreur, activité non créée | OK |
| A12 | Modifier une activité sans changer la photo | Modifier le nom ou la description, laisser le champ photo vide | Modification enregistrée, photo existante conservée | OK |
| A13 | Supprimer une activité utilisée par un groupe | Essayer de supprimer une activité qui a au moins un groupe | Bouton de suppression désactivé | OK |
| A14 | Supprimer une activité inutilisée | Supprimer une activité sans aucun groupe | Activité supprimée, message de confirmation | OK |
| A15 | Ajouter un groupe | « Gestion des groupes » → « Ajouter un groupe », choisir une activité | Groupe créé, visible en premier dans la liste | OK |
| A16 | Supprimer un groupe contenant des membres ou des entraînements | Essayer de supprimer un tel groupe | Bouton de suppression désactivé | OK |
| A17 | Supprimer un groupe inutilisé | Supprimer un groupe sans membre ni entraînement | Groupe supprimé, message de confirmation | OK |
| A18 | Consulter le détail d'un groupe | Ouvrir un groupe depuis la liste | Informations du groupe et liste de ses membres, le plus récemment affecté en premier | OK |
| A19 | Ajouter un entraînement | « Gestion des entraînements » → « Ajouter un entraînement », choisir un groupe, une date et des horaires | Séance créée avec le statut « prévu » | OK |
| A20 | Ajouter un entraînement avec une heure de fin avant l'heure de début | Heure de fin antérieure à l'heure de début | Message d'erreur, séance non créée | OK |
| A21 | Ajouter un entraînement qui chevauche une séance existante | Même groupe, même date, horaires qui se chevauchent avec une séance déjà « prévue » | Message d'erreur, séance non créée | OK |
| A22 | Annuler un entraînement | Modifier une séance, passer le statut à « annulé » | Séance toujours visible dans le planning, avec le badge « Annulé » | OK |
| A23 | Générer les cotisations du mois | « Gestion des cotisations » → « Générer les cotisations du mois », choisir une activité, un mois et une échéance | Une cotisation créée pour chaque membre actif de l'activité qui n'en a pas déjà une pour ce mois | OK |
| A24 | Générer deux fois les cotisations du même mois | Relancer la génération pour la même activité et le même mois | Aucune cotisation en double créée | OK |
| A25 | Enregistrer un paiement | Modifier une cotisation « non payée », passer le statut à « payée » avec une date de paiement | Cotisation marquée payée avec sa date | OK |
| A26 | Enregistrer un paiement sans date | Passer le statut à « payée » sans remplir la date de paiement | Message d'erreur, cotisation non modifiée | OK |
| A27 | Supprimer une cotisation | Supprimer une cotisation depuis la liste | Cotisation supprimée, message de confirmation | OK |
| A28 | Ajouter une annonce | « Gestion des annonces » → « Ajouter une annonce », remplir le formulaire avec une photo | Annonce créée, visible en premier dans la liste | OK |
| A29 | Supprimer une annonce | Supprimer une annonce depuis la liste | Annonce supprimée, message de confirmation | OK |
| A30 | Accès membre refusé à un administrateur | Un administrateur essaie d'ouvrir une page `membre/...` | Redirection vers son propre tableau de bord | OK |

## 4. Règles de gestion transversales

| ID | Règle | Vérification | Statut |
|---|---|---|---|
| R1 | Une demande d'adhésion ne crée pas automatiquement un compte | Voir V7, A3 | OK |
| R2 | Seul l'administrateur peut accepter ou refuser une demande | Aucune action d'acceptation/refus accessible côté membre ou visiteur | OK |
| R3 | Un motif est obligatoire en cas de refus | Voir A4, A5 | OK |
| R4 | Chaque compte possède une adresse e-mail unique | Voir V8, M8 | OK |
| R5 | Un compte désactivé ne peut plus se connecter | Voir V16 | OK |
| R6 | Le groupe affecté au membre doit correspondre à l'activité retenue pour son adhésion | Voir A8 | OK |
| R7 | Un membre consulte uniquement le planning de son groupe et ses propres cotisations | Voir M3, M5 | OK |
| R8 | L'heure de fin d'une séance doit être postérieure à l'heure de début | Voir A20 | OK |
| R9 | Deux entraînements d'un même groupe ne peuvent pas se chevaucher | Voir A21 | OK |
| R10 | Une séance annulée reste identifiable dans le planning | Voir A22 | OK |
| R11 | Le tarif mensuel d'une activité doit être strictement positif | Voir A11 | OK |
| R12 | Le montant d'une cotisation est fixé au tarif mensuel au moment de sa génération | Générer une cotisation, puis modifier le tarif de l'activité : le montant déjà généré ne change pas | OK |
| R13 | Une même cotisation ne peut pas être générée plusieurs fois pour un même membre et un même mois | Voir A24 | OK |
| R14 | Une cotisation payée possède une date de paiement, une cotisation non payée n'en possède pas | Voir A25, A26 | OK |
| R15 | Une activité liée à des groupes ne peut pas être supprimée | Voir A13 | OK |
| R16 | Un groupe contenant des membres ou des entraînements ne peut pas être supprimé | Voir A16 | OK |
| R17 | Les annonces réservées aux membres ne sont pas accessibles aux visiteurs | Voir V5 | OK |
| R18 | Les pages d'administration sont réservées à l'administrateur, les pages membre au membre | Voir M12, A30 | OK |
