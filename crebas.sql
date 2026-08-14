/*==============================================================*/
/* MCD OFFICIEL DU PROJET — Généré par PowerAMC                */
/* Date de création : 12/08/2026                               */
/* SGBD cible : MySQL 5.0 / MariaDB                            */
/*                                                              */
/* ⚠️  CE FICHIER EST LE MODÈLE CONCEPTUEL DE RÉFÉRENCE         */
/*     Il n'est PAS importé directement — voir oeuvre.sql       */
/*     pour le schéma utilisé en production par le code PHP.   */
/*                                                              */
/* Problèmes connus dans ce schéma (ne pas importer tel quel) :*/
/* 1. Dépendance circulaire FK entre OEUVRE_LITERAIRE et        */
/*    QR_CODE (chaque table référence l'autre)                  */
/* 2. Toutes les PK sont varchar(250) — performance dégradée   */
/* 3. Fautes de frappe : OEUVRE_LITTTERAIRE (3×T),              */
/*    DESCEIPTION_CATEGORIE, ADDDRESSE_MAIL (3×D)               */
/* 4. IMAGE_OEUVRE et CODE_QR en LONGBLOB — stockage en DB     */
/*    déconseillé, préférer stockage fichier                    */
/*==============================================================*/

-- ────────────────────────────────────────────────────────────
-- Suppression dans l'ordre inverse des dépendances FK
-- ────────────────────────────────────────────────────────────
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ADMINISTRATEUR;
DROP TABLE IF EXISTS CONSULTER;
DROP TABLE IF EXISTS OEUVRE_LITERAIRE;
DROP TABLE IF EXISTS QR_CODE;
DROP TABLE IF EXISTS BIBLIOTECAIRE;
DROP TABLE IF EXISTS CATEGORIE;
DROP TABLE IF EXISTS VISITEUR;

SET FOREIGN_KEY_CHECKS = 1;

/*==============================================================*/
/* Table : VISITEUR — utilisateurs simples                      */
/*==============================================================*/
CREATE TABLE VISITEUR (
   ID_VISITEUR_         varchar(250) NOT NULL COMMENT 'PK générée par uniqid() PHP',
   NOM                  char(250)    DEFAULT NULL,
   PRENOM               char(250)    DEFAULT NULL,
   ADDRESSE_MAIL        varchar(250) DEFAULT NULL COMMENT 'Faute de frappe conservée (double D)',
   MOT_DE_PASSE         varchar(250) DEFAULT NULL COMMENT 'Hash bcrypt 60 chars — varchar(250) suffisant',
   PRIMARY KEY (ID_VISITEUR_)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : BIBLIOTECAIRE — gestionnaires d'œuvres              */
/*==============================================================*/
CREATE TABLE BIBLIOTECAIRE (
   ID_BIBLIOTECAIRE     varchar(250)  NOT NULL,
   NOM                  char(250)     DEFAULT NULL,
   PRENOM               char(250)     DEFAULT NULL,
   ADDRESSE_MAIL        varchar(250)  DEFAULT NULL,
   MOT_DE_PASSE         varchar(250)  DEFAULT NULL,
   CODE_BIBLIOTHECAIRE  numeric(8,0)  DEFAULT NULL,
   PRIMARY KEY (ID_BIBLIOTECAIRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : CATEGORIE — genres / catégories littéraires          */
/*==============================================================*/
CREATE TABLE CATEGORIE (
   ID_CATEGORIE          varchar(250) NOT NULL,
   NOM_CATEGORIE         char(250)    DEFAULT NULL,
   DESCRIPTION_CATEGORIE varchar(250) DEFAULT NULL COMMENT 'Corrigé : DESCEIPTION → DESCRIPTION',
   PRIMARY KEY (ID_CATEGORIE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : QR_CODE — codes QR générés                           */
/* ⚠️  Dépendance circulaire avec OEUVRE_LITERAIRE :            */
/*     FK ajoutée après création des deux tables                */
/*==============================================================*/
CREATE TABLE QR_CODE (
   ID_QR_CODE              varchar(250) NOT NULL,
   OEUVRE_LITTTERAIRE      varchar(250) NOT NULL  COMMENT 'FK vers OEUVRE_LITERAIRE',
   OEU_OEUVRE_LITTTERAIRE  varchar(250) NOT NULL  COMMENT 'FK secondaire (relation multiple)',
   CODE_QR                 longblob     DEFAULT NULL COMMENT 'Image QR en blob — déconseillé, préférer URL',
   DATE_GENERATION         bigint       DEFAULT NULL COMMENT 'Timestamp UNIX',
   STATUE_QR_CODE          text         DEFAULT NULL COMMENT 'Statut : actif, expiré, etc.',
   LIEN__URL               varchar(250) DEFAULT NULL COMMENT 'URL pointée par le QR',
   DATE_MODIFICATION       bigint       DEFAULT NULL,
   PRIMARY KEY (ID_QR_CODE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : OEUVRE_LITERAIRE — entité centrale                   */
/*==============================================================*/
CREATE TABLE OEUVRE_LITERAIRE (
   OEUVRE_LITTTERAIRE   varchar(250) NOT NULL  COMMENT 'PK — faute de frappe conservée (3×T)',
   ID_CATEGORIE         varchar(250) NOT NULL  COMMENT 'FK → CATEGORIE',
   ID_BIBLIOTECAIRE     varchar(250) NOT NULL  COMMENT 'FK → BIBLIOTECAIRE',
   ID_QR_CODE           varchar(250) NOT NULL  COMMENT 'FK → QR_CODE',
   QR__ID_QR_CODE       varchar(250) NOT NULL  COMMENT 'FK secondaire → QR_CODE',
   TITRE_OEUVRE         char(250)    DEFAULT NULL,
   AUTEUR_OEUVRE        char(250)    DEFAULT NULL,
   DATE_DE_PUBLICATION  bigint       DEFAULT NULL COMMENT 'Année ou timestamp UNIX',
   RESUME               text         DEFAULT NULL,
   DESCRIPTION          varchar(250) DEFAULT NULL,
   IMAGE_OEUVRE         longblob     DEFAULT NULL COMMENT 'Image en blob — déconseillé, préférer chemin fichier',
   QR_CODE              longblob     DEFAULT NULL COMMENT 'QR code en blob — déconseillé',
   PRIMARY KEY (OEUVRE_LITTTERAIRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : ADMINISTRATEUR                                       */
/*==============================================================*/
CREATE TABLE ADMINISTRATEUR (
   ID_ADMINISTRATEUR    varchar(250)  NOT NULL,
   OEUVRE_LITTTERAIRE   varchar(250)  NOT NULL  COMMENT 'FK → OEUVRE_LITERAIRE',
   ID_BIBLIOTECAIRE     varchar(250)  NOT NULL  COMMENT 'FK → BIBLIOTECAIRE',
   NOM                  char(250)     DEFAULT NULL,
   PRENOM               char(250)     DEFAULT NULL,
   ADDDRESSE_MAIL       varchar(250)  DEFAULT NULL COMMENT 'Faute de frappe : triple D',
   MOT_DE_PASSE         varchar(250)  DEFAULT NULL,
   CODE_ADMINISTRATEUR  numeric(8,0)  DEFAULT NULL,
   PRIMARY KEY (ID_ADMINISTRATEUR)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*==============================================================*/
/* Table : CONSULTER — traçabilité consultations                */
/*==============================================================*/
CREATE TABLE CONSULTER (
   ID_VISITEUR_        varchar(250) NOT NULL  COMMENT 'FK → VISITEUR',
   OEUVRE_LITTTERAIRE  varchar(250) NOT NULL  COMMENT 'FK → OEUVRE_LITERAIRE',
   PRIMARY KEY (ID_VISITEUR_, OEUVRE_LITTTERAIRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ────────────────────────────────────────────────────────────
-- Contraintes FK (après création de toutes les tables)
-- ────────────────────────────────────────────────────────────
ALTER TABLE ADMINISTRATEUR
   ADD CONSTRAINT FK_ADMINIST_CREER_OEUVRE_L
   FOREIGN KEY (OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE);

ALTER TABLE ADMINISTRATEUR
   ADD CONSTRAINT FK_ADMINIST_GERER_BIBLIOTE
   FOREIGN KEY (ID_BIBLIOTECAIRE) REFERENCES BIBLIOTECAIRE (ID_BIBLIOTECAIRE);

ALTER TABLE CONSULTER
   ADD CONSTRAINT FK_CONSULTE_CONSULTER_OEUVRE_L
   FOREIGN KEY (OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE);

ALTER TABLE CONSULTER
   ADD CONSTRAINT FK_CONSULTE_CONSULTER_VISITEUR
   FOREIGN KEY (ID_VISITEUR_) REFERENCES VISITEUR (ID_VISITEUR_);

ALTER TABLE OEUVRE_LITERAIRE
   ADD CONSTRAINT FK_OEUVRE_L_CLASSER_CATEGORI
   FOREIGN KEY (ID_CATEGORIE) REFERENCES CATEGORIE (ID_CATEGORIE);

ALTER TABLE OEUVRE_LITERAIRE
   ADD CONSTRAINT FK_OEUVRE_L_ENREGISTR_BIBLIOTE
   FOREIGN KEY (ID_BIBLIOTECAIRE) REFERENCES BIBLIOTECAIRE (ID_BIBLIOTECAIRE);

-- ⚠️ Ces deux FK créent la dépendance circulaire QR_CODE ↔ OEUVRE_LITERAIRE
-- Elles nécessitent que QR_CODE soit déjà peuplée avant d'insérer dans OEUVRE_LITERAIRE
-- Solution en production : désactiver SET FOREIGN_KEY_CHECKS=0 pendant les insertions
ALTER TABLE OEUVRE_LITERAIRE
   ADD CONSTRAINT FK_OEUVRE_L_POSSEDER3_QR_CODE
   FOREIGN KEY (ID_QR_CODE) REFERENCES QR_CODE (ID_QR_CODE);

ALTER TABLE OEUVRE_LITERAIRE
   ADD CONSTRAINT FK_OEUVRE_L_POSSEDER4_QR_CODE
   FOREIGN KEY (QR__ID_QR_CODE) REFERENCES QR_CODE (ID_QR_CODE);

ALTER TABLE QR_CODE
   ADD CONSTRAINT FK_QR_CODE_POSSEDER_OEUVRE_L
   FOREIGN KEY (OEU_OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE);

ALTER TABLE QR_CODE
   ADD CONSTRAINT FK_QR_CODE_POSSEDER2_OEUVRE_L
   FOREIGN KEY (OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE);
