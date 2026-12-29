-- ==================================================
-- CLUB PULSE — SCRIPT DE CRÉATION DE LA BASE
-- Ce script crée la base de données et ses 7 tables,
-- à partir du MLD (Conception/MLD.md).
-- ==================================================

-- On crée la base si elle n'existe pas déjà.
-- utf8mb4 permet d'enregistrer les accents et les emojis sans problème.
CREATE DATABASE IF NOT EXISTS club_pulse
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Toutes les instructions suivantes s'appliquent à cette base.
USE club_pulse;

-- Indique à MySQL que ce fichier est encodé en UTF-8, pour que les
-- accents soient interprétés correctement quel que soit l'encodage
-- utilisé par défaut lors de l'import (ex. phpMyAdmin).
SET NAMES utf8mb4;

-- On désactive un instant la vérification des clés étrangères,
-- pour pouvoir supprimer les tables dans n'importe quel ordre
-- (utile si on relance le script plusieurs fois pendant les tests).
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ANNONCE;
DROP TABLE IF EXISTS COTISATION;
DROP TABLE IF EXISTS ENTRAINEMENT;
DROP TABLE IF EXISTS UTILISATEUR;
DROP TABLE IF EXISTS DEMANDE_ADHESION;
DROP TABLE IF EXISTS GROUPE;
DROP TABLE IF EXISTS ACTIVITE;

-- On réactive la vérification des clés étrangères pour la création.
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------
-- ACTIVITE
-- Les disciplines sportives proposées par le club.
-- --------------------------------------------------

CREATE TABLE ACTIVITE (
  id_activite    INT UNSIGNED AUTO_INCREMENT,

  nom            VARCHAR(100) NOT NULL,
  description    TEXT NOT NULL,

  -- On stocke seulement le nom du fichier (ou son chemin),
  -- pas l'image elle-même.
  image          VARCHAR(255) NOT NULL,

  -- Sert de base au calcul des cotisations générées pour cette activité.
  tarif_mensuel  DECIMAL(6, 2) NOT NULL,

  PRIMARY KEY (id_activite),

  CONSTRAINT chk_activite_tarif CHECK (tarif_mensuel > 0)
) ENGINE = InnoDB;

-- --------------------------------------------------
-- GROUPE
-- Un groupe rassemble des membres pratiquant une même activité.
-- --------------------------------------------------

CREATE TABLE GROUPE (
  id_groupe    INT UNSIGNED AUTO_INCREMENT,

  nom          VARCHAR(50) NOT NULL,

  id_activite  INT UNSIGNED NOT NULL,

  PRIMARY KEY (id_groupe),

  -- On ne supprime pas une activité tant qu'elle comporte des groupes.
  CONSTRAINT fk_groupe_activite
    FOREIGN KEY (id_activite) REFERENCES ACTIVITE (id_activite)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- DEMANDE_ADHESION
-- Demande envoyée par un visiteur souhaitant rejoindre le club.
-- La clé étrangère vers UTILISATEUR (id_traitant) est ajoutée plus bas,
-- une fois la table UTILISATEUR créée (référence croisée entre les deux
-- tables : UTILISATEUR.id_demande référence aussi DEMANDE_ADHESION).
-- --------------------------------------------------

CREATE TABLE DEMANDE_ADHESION (
  id_demande        INT UNSIGNED AUTO_INCREMENT,

  nom               VARCHAR(50)  NOT NULL,
  prenom            VARCHAR(50)  NOT NULL,
  email             VARCHAR(100) NOT NULL,
  telephone         VARCHAR(20)  NOT NULL,

  -- Mot de passe choisi par le demandeur dès l'envoi de sa demande
  -- (repris tel quel pour son compte si la demande est acceptée).
  mot_de_passe      VARCHAR(255) NOT NULL,

  statut            ENUM('en attente', 'acceptée', 'refusée') NOT NULL DEFAULT 'en attente',

  -- Rempli uniquement en cas de refus.
  motif_refus       TEXT NULL,

  date_demande      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Rempli seulement une fois la demande acceptée ou refusée.
  date_traitement   DATETIME NULL,

  id_activite       INT UNSIGNED NOT NULL,

  -- Administrateur ayant traité la demande ; NULL tant qu'elle est en attente.
  id_traitant       INT UNSIGNED NULL,

  PRIMARY KEY (id_demande),

  -- Une demande en attente n'a ni traitant, ni date de traitement, ni motif.
  -- Une demande acceptée ou refusée a obligatoirement un traitant et une
  -- date de traitement ; seul un refus a un motif.
  CONSTRAINT chk_demande_traitement CHECK (
    (statut = 'en attente' AND id_traitant IS NULL AND date_traitement IS NULL AND motif_refus IS NULL)
    OR (statut = 'acceptée' AND id_traitant IS NOT NULL AND date_traitement IS NOT NULL AND motif_refus IS NULL)
    OR (statut = 'refusée' AND id_traitant IS NOT NULL AND date_traitement IS NOT NULL AND motif_refus IS NOT NULL)
  ),

  -- On ne supprime pas une activité tant que des demandes la concernent.
  CONSTRAINT fk_demande_activite
    FOREIGN KEY (id_activite) REFERENCES ACTIVITE (id_activite)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- UTILISATEUR
-- Les membres ET l'administrateur sont stockés dans la même table ;
-- la colonne "role" permet de les distinguer.
-- --------------------------------------------------

CREATE TABLE UTILISATEUR (
  id_utilisateur  INT UNSIGNED AUTO_INCREMENT,

  nom             VARCHAR(50)  NOT NULL,
  prenom          VARCHAR(50)  NOT NULL,

  -- "email" est unique : deux comptes ne peuvent pas avoir le même.
  email           VARCHAR(100) NOT NULL,
  telephone       VARCHAR(20)  NOT NULL,

  -- On ne stocke jamais un mot de passe en clair : "mot_de_passe"
  -- contiendra le résultat de password_hash(), d'où les 255 caractères.
  mot_de_passe    VARCHAR(255) NOT NULL,

  -- ENUM : la colonne ne peut contenir qu'une de ces deux valeurs.
  role            ENUM('administrateur', 'membre') NOT NULL DEFAULT 'membre',

  -- Permet à l'administrateur d'activer ou de désactiver un compte.
  est_actif       BOOLEAN NOT NULL DEFAULT TRUE,

  date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Renseigné uniquement pour les membres (NULL pour l'administrateur).
  id_groupe       INT UNSIGNED NULL,

  -- Demande d'adhésion à l'origine du compte ; une même demande ne peut
  -- être rattachée qu'à un seul compte (contrainte UNIQUE ci-dessous).
  id_demande      INT UNSIGNED NULL,

  PRIMARY KEY (id_utilisateur),
  UNIQUE KEY uq_utilisateur_email (email),
  UNIQUE KEY uq_utilisateur_demande (id_demande),

  -- On ne supprime pas un groupe tant qu'il compte des membres.
  CONSTRAINT fk_utilisateur_groupe
    FOREIGN KEY (id_groupe) REFERENCES GROUPE (id_groupe)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  CONSTRAINT fk_utilisateur_demande
    FOREIGN KEY (id_demande) REFERENCES DEMANDE_ADHESION (id_demande)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE = InnoDB;

-- Référence croisée : l'administrateur ayant traité une demande.
-- Ajoutée seulement maintenant, une fois UTILISATEUR créée.
ALTER TABLE DEMANDE_ADHESION
  ADD CONSTRAINT fk_demande_traitant
    FOREIGN KEY (id_traitant) REFERENCES UTILISATEUR (id_utilisateur)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- --------------------------------------------------
-- ENTRAINEMENT
-- Une séance planifiée pour un groupe.
-- --------------------------------------------------

CREATE TABLE ENTRAINEMENT (
  id_entrainement  INT UNSIGNED AUTO_INCREMENT,

  date_seance      DATE NOT NULL,
  heure_debut      TIME NOT NULL,
  heure_fin        TIME NOT NULL,
  lieu             VARCHAR(100) NOT NULL,
  nom_entraineur   VARCHAR(100) NOT NULL,

  statut           ENUM('prévu', 'annulé') NOT NULL DEFAULT 'prévu',

  id_groupe        INT UNSIGNED NOT NULL,

  PRIMARY KEY (id_entrainement),

  CONSTRAINT chk_entrainement_horaires CHECK (heure_fin > heure_debut),

  -- On ne supprime pas un groupe tant qu'il a des entraînements planifiés.
  CONSTRAINT fk_entrainement_groupe
    FOREIGN KEY (id_groupe) REFERENCES GROUPE (id_groupe)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- COTISATION
-- Cotisation mensuelle due par un membre pour son activité.
-- --------------------------------------------------

CREATE TABLE COTISATION (
  id_cotisation  INT UNSIGNED AUTO_INCREMENT,

  -- Mois concerné, stocké comme le premier jour du mois
  -- (ex. 2026-12-01 pour "Décembre 2026").
  periode        DATE NOT NULL,

  -- Repris du tarif mensuel de l'activité au moment de la génération ;
  -- reste inchangé si ce tarif est modifié ensuite.
  montant        DECIMAL(6, 2) NOT NULL,

  date_echeance  DATE NOT NULL,

  statut         ENUM('non payée', 'payée') NOT NULL DEFAULT 'non payée',

  -- Obligatoire seulement si la cotisation est payée.
  date_paiement  DATE NULL,

  id_membre      INT UNSIGNED NOT NULL,

  PRIMARY KEY (id_cotisation),

  -- Une seule cotisation par membre et par mois.
  UNIQUE KEY uq_cotisation_membre_periode (id_membre, periode),

  CONSTRAINT chk_cotisation_montant CHECK (montant > 0),

  CONSTRAINT chk_cotisation_paiement CHECK (
    (statut = 'non payée' AND date_paiement IS NULL)
    OR (statut = 'payée' AND date_paiement IS NOT NULL)
  ),

  CONSTRAINT fk_cotisation_membre
    FOREIGN KEY (id_membre) REFERENCES UTILISATEUR (id_utilisateur)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- ANNONCE
-- Publiée par l'administrateur ; ne dépend d'aucune autre table.
-- --------------------------------------------------

CREATE TABLE ANNONCE (
  id_annonce         INT UNSIGNED AUTO_INCREMENT,

  titre              VARCHAR(150) NOT NULL,
  contenu            TEXT NOT NULL,

  -- On stocke seulement le nom du fichier (ou son chemin),
  -- pas l'image elle-même.
  image              VARCHAR(255) NOT NULL,

  date_publication   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  visibilite         ENUM('publique', 'membres') NOT NULL DEFAULT 'publique',

  PRIMARY KEY (id_annonce)
) ENGINE = InnoDB;
