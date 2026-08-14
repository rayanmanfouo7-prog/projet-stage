-- ============================================================
-- install.sql — Schéma complet aligné sur le MCD + fonctionnalités
-- Application : Œuvres Littéraires QR
-- MariaDB 10.4.32 / XAMPP — importer dans phpMyAdmin (base `oeuvre`)
--
-- v2 — 2026-08-14 : Ajouts pour couvrir toutes les fonctionnalités :
--  + Table AUTEUR (infos biographiques dédiées)
--  + OEUVRE_LITERAIRE : ID_AUTEUR (FK), FICHIER_AUDIO, LANGUE, DATE_MODIFICATION
--  + CONSULTER : EST_ANONYME (scans QR sans compte)
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;

DROP TABLE IF EXISTS CONSULTER;
DROP TABLE IF EXISTS QR_CODE;
DROP TABLE IF EXISTS OEUVRE_LITERAIRE;
DROP TABLE IF EXISTS ADMINISTRATEUR;
DROP TABLE IF EXISTS BIBLIOTECAIRE;
DROP TABLE IF EXISTS CATEGORIE;
DROP TABLE IF EXISTS AUTEUR;
DROP TABLE IF EXISTS VISITEUR;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- AUTEUR — informations biographiques dédiées
-- Fonctionnalité : "Consulter les informations relatives à l'auteur"
--                  "Ajouter, modifier, supprimer les informations des auteurs" (admin)
-- ------------------------------------------------------------
CREATE TABLE AUTEUR (
  ID_AUTEUR       VARCHAR(250)  NOT NULL COMMENT 'uniqid() PHP — AUT_xxxx',
  NOM             VARCHAR(250)  NOT NULL,
  PRENOM          VARCHAR(250)  DEFAULT NULL,
  NATIONALITE     VARCHAR(100)  DEFAULT NULL,
  DATE_NAISSANCE  INT           DEFAULT NULL COMMENT 'Année de naissance',
  DATE_DECES      INT           DEFAULT NULL COMMENT 'Année de décès (NULL si vivant)',
  BIOGRAPHIE      TEXT          DEFAULT NULL COMMENT 'Présentation complète de l''auteur',
  IMAGE_AUTEUR    VARCHAR(500)  DEFAULT NULL COMMENT 'Chemin relatif photo de l''auteur',
  PRIMARY KEY (ID_AUTEUR)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- VISITEUR — utilisateurs simples (s'inscrivent eux-mêmes)
-- ------------------------------------------------------------
CREATE TABLE VISITEUR (
  ID_VISITEUR_    VARCHAR(250) NOT NULL COMMENT 'uniqid() PHP — VIS_xxxx',
  NOM             CHAR(250)    DEFAULT NULL,
  PRENOM          CHAR(250)    DEFAULT NULL,
  ADDRESSE_MAIL   VARCHAR(250) DEFAULT NULL COMMENT 'Double D conservé pour cohérence MCD',
  MOT_DE_PASSE    VARCHAR(250) DEFAULT NULL COMMENT 'Hash bcrypt',
  PRIMARY KEY (ID_VISITEUR_),
  UNIQUE KEY uq_visiteur_email (ADDRESSE_MAIL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- BIBLIOTECAIRE — gestionnaires d'œuvres (créés par l'admin)
-- ------------------------------------------------------------
CREATE TABLE BIBLIOTECAIRE (
  ID_BIBLIOTECAIRE      VARCHAR(250)  NOT NULL COMMENT 'uniqid() PHP — BIB_xxxx',
  NOM                   CHAR(250)     DEFAULT NULL,
  PRENOM                CHAR(250)     DEFAULT NULL,
  ADDRESSE_MAIL         VARCHAR(250)  DEFAULT NULL,
  MOT_DE_PASSE          VARCHAR(250)  DEFAULT NULL COMMENT 'Hash bcrypt',
  CODE_BIBLIOTHECAIRE   INT           DEFAULT NULL,
  PRIMARY KEY (ID_BIBLIOTECAIRE),
  UNIQUE KEY uq_bib_email (ADDRESSE_MAIL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- CATEGORIE — catégories / genres littéraires
-- ------------------------------------------------------------
CREATE TABLE CATEGORIE (
  ID_CATEGORIE           VARCHAR(250) NOT NULL COMMENT 'uniqid() PHP — CAT_xxxx',
  NOM_CATEGORIE          CHAR(250)    DEFAULT NULL,
  DESCRIPTION_CATEGORIE  VARCHAR(500) DEFAULT NULL,
  PRIMARY KEY (ID_CATEGORIE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- ADMINISTRATEUR — super-utilisateurs (gèrent bibliothécaires)
-- ------------------------------------------------------------
CREATE TABLE ADMINISTRATEUR (
  ID_ADMINISTRATEUR    VARCHAR(250)  NOT NULL COMMENT 'uniqid() PHP — ADM_xxxx',
  ID_BIBLIOTECAIRE     VARCHAR(250)  DEFAULT NULL COMMENT 'FK → BIBLIOTECAIRE (nullable)',
  NOM                  CHAR(250)     DEFAULT NULL,
  PRENOM               CHAR(250)     DEFAULT NULL,
  ADDRESSE_MAIL        VARCHAR(250)  DEFAULT NULL,
  MOT_DE_PASSE         VARCHAR(250)  DEFAULT NULL COMMENT 'Hash bcrypt',
  CODE_ADMINISTRATEUR  INT           DEFAULT NULL,
  PRIMARY KEY (ID_ADMINISTRATEUR),
  UNIQUE KEY uq_admin_email (ADDRESSE_MAIL),
  CONSTRAINT FK_ADMINIST_GERER_BIBLIOTE
    FOREIGN KEY (ID_BIBLIOTECAIRE) REFERENCES BIBLIOTECAIRE (ID_BIBLIOTECAIRE)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- OEUVRE_LITERAIRE — entité centrale du catalogue
-- v2 : + ID_AUTEUR (FK → AUTEUR), FICHIER_AUDIO, LANGUE, DATE_MODIFICATION
-- ------------------------------------------------------------
CREATE TABLE OEUVRE_LITERAIRE (
  OEUVRE_LITTTERAIRE   VARCHAR(250)  NOT NULL COMMENT 'PK uniqid() PHP — OEU_xxxx',
  ID_CATEGORIE         VARCHAR(250)  DEFAULT NULL COMMENT 'FK → CATEGORIE',
  ID_BIBLIOTECAIRE     VARCHAR(250)  DEFAULT NULL COMMENT 'FK → BIBLIOTECAIRE',
  ID_AUTEUR            VARCHAR(250)  DEFAULT NULL COMMENT 'FK → AUTEUR',
  TITRE_OEUVRE         VARCHAR(500)  NOT NULL,
  AUTEUR_OEUVRE        VARCHAR(250)  DEFAULT NULL COMMENT 'Texte libre — utilisé si ID_AUTEUR est NULL',
  DATE_DE_PUBLICATION  INT           DEFAULT NULL COMMENT 'Année ex: 1844',
  DATE_MODIFICATION    BIGINT        DEFAULT NULL COMMENT 'Timestamp UNIX — dernière modif admin',
  RESUME               TEXT          DEFAULT NULL,
  DESCRIPTION          VARCHAR(500)  DEFAULT NULL COMMENT 'Thèmes principaux',
  AUTRES_OEUVRES       TEXT          DEFAULT NULL COMMENT 'Autres œuvres du même auteur',
  IMAGE_OEUVRE         VARCHAR(500)  DEFAULT NULL COMMENT 'Chemin relatif fichier',
  FICHIER_AUDIO        VARCHAR(500)  DEFAULT NULL COMMENT 'Chemin fichier audio (mp3/ogg) — fonctionnalité lecture audio',
  LANGUE               VARCHAR(10)   DEFAULT 'fr' COMMENT 'Langue principale : fr, en, ar, es…',
  PRIMARY KEY (OEUVRE_LITTTERAIRE),
  CONSTRAINT FK_OEUVRE_CLASSER_CATEGORI
    FOREIGN KEY (ID_CATEGORIE) REFERENCES CATEGORIE (ID_CATEGORIE)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT FK_OEUVRE_ENREGISTR_BIBLIOTE
    FOREIGN KEY (ID_BIBLIOTECAIRE) REFERENCES BIBLIOTECAIRE (ID_BIBLIOTECAIRE)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT FK_OEUVRE_AUTEUR
    FOREIGN KEY (ID_AUTEUR) REFERENCES AUTEUR (ID_AUTEUR)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- QR_CODE — codes QR générés pour chaque œuvre
-- Relation : une œuvre peut avoir plusieurs QR codes (historique)
-- ------------------------------------------------------------
CREATE TABLE QR_CODE (
  ID_QR_CODE          VARCHAR(250)  NOT NULL COMMENT 'uniqid() PHP — QR_xxxx',
  OEUVRE_LITTTERAIRE  VARCHAR(250)  NOT NULL COMMENT 'FK → OEUVRE_LITERAIRE',
  LIEN_URL            VARCHAR(500)  DEFAULT NULL COMMENT 'URL encodée dans le QR',
  DATE_GENERATION     BIGINT        DEFAULT NULL COMMENT 'Timestamp UNIX',
  DATE_MODIFICATION   BIGINT        DEFAULT NULL,
  STATUT_QR_CODE      ENUM('actif','inactif','expiré') DEFAULT 'actif',
  PRIMARY KEY (ID_QR_CODE),
  CONSTRAINT FK_QR_CODE_OEUVRE
    FOREIGN KEY (OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- CONSULTER — traçabilité consultations (connecté ET anonyme)
-- EST_ANONYME = 1 → scan QR sans compte (ID_VISITEUR_ peut être NULL)
-- ------------------------------------------------------------
CREATE TABLE CONSULTER (
  ID_CONSULTER        VARCHAR(250)  NOT NULL COMMENT 'uniqid() PHP',
  ID_VISITEUR_        VARCHAR(250)  DEFAULT NULL COMMENT 'FK → VISITEUR (NULL si anonyme)',
  OEUVRE_LITTTERAIRE  VARCHAR(250)  NOT NULL    COMMENT 'FK → OEUVRE_LITERAIRE',
  DATE_CONSULTATION   BIGINT        DEFAULT NULL COMMENT 'Timestamp UNIX',
  EST_ANONYME         TINYINT(1)    DEFAULT 0   COMMENT '1 = scan QR sans compte',
  PRIMARY KEY (ID_CONSULTER),
  CONSTRAINT FK_CONSULTER_VISITEUR
    FOREIGN KEY (ID_VISITEUR_) REFERENCES VISITEUR (ID_VISITEUR_)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT FK_CONSULTER_OEUVRE
    FOREIGN KEY (OEUVRE_LITTTERAIRE) REFERENCES OEUVRE_LITERAIRE (OEUVRE_LITTTERAIRE)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- DONNÉES DE BASE — catégories par défaut
-- ============================================================
INSERT INTO CATEGORIE (ID_CATEGORIE, NOM_CATEGORIE, DESCRIPTION_CATEGORIE) VALUES
('CAT_roman',    'Roman',    'Récit fictif en prose de longueur importante'),
('CAT_poesie',   'Poésie',   'Œuvre littéraire jouant sur le rythme et les sonorités'),
('CAT_theatre',  'Théâtre',  'Texte destiné à être joué sur scène'),
('CAT_essai',    'Essai',    'Réflexion argumentée sur un sujet'),
('CAT_nouvelle', 'Nouvelle', 'Récit court à chute'),
('CAT_discours', 'Discours', 'Texte oratoire ou politique'),
('CAT_autre',    'Autre',    'Autre forme littéraire');

-- ============================================================
-- DONNÉES DE TEST — auteurs, bibliothécaire, œuvres, QR codes
-- ============================================================

-- Auteurs
INSERT INTO AUTEUR (ID_AUTEUR, NOM, PRENOM, NATIONALITE, DATE_NAISSANCE, DATE_DECES, BIOGRAPHIE) VALUES
('AUT_001', 'Dumas',      'Alexandre', 'Française', 1802, 1870,
 'Alexandre Dumas est un romancier et dramaturge français du XIXe siècle, célèbre pour ses romans d''aventure historiques.'),
('AUT_002', 'Hugo',       'Victor',    'Française', 1802, 1885,
 'Victor Hugo est le chef de file du romantisme français, poète, romancier et homme politique.'),
('AUT_003', 'Racine',     'Jean',      'Française', 1639, 1699,
 'Jean Racine est un dramaturge français du XVIIe siècle, maître de la tragédie classique.'),
('AUT_004', 'Baudelaire', 'Charles',   'Française', 1821, 1867,
 'Charles Baudelaire est un poète français, précurseur du symbolisme, auteur des Fleurs du mal.');

-- Bibliothécaire de test (MDP : "password")
INSERT INTO BIBLIOTECAIRE (ID_BIBLIOTECAIRE, NOM, PRENOM, ADDRESSE_MAIL, MOT_DE_PASSE, CODE_BIBLIOTHECAIRE)
VALUES ('BIB_001', 'Martin', 'Sophie', 'sophie.martin@bibliotheque.fr',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 12345);

SET FOREIGN_KEY_CHECKS = 0;

-- Œuvres avec ID_AUTEUR, LANGUE et DATE_MODIFICATION
INSERT INTO OEUVRE_LITERAIRE
  (OEUVRE_LITTTERAIRE, ID_CATEGORIE, ID_BIBLIOTECAIRE, ID_AUTEUR,
   TITRE_OEUVRE, AUTEUR_OEUVRE, DATE_DE_PUBLICATION, DATE_MODIFICATION,
   RESUME, DESCRIPTION, AUTRES_OEUVRES, LANGUE) VALUES
('OEU_001', 'CAT_roman',   'BIB_001', 'AUT_001',
 'Le Comte de Monte-Cristo', 'Alexandre Dumas', 1844, UNIX_TIMESTAMP(),
 'Edmond Dantès, marin marseillais trahi par ses ennemis, est emprisonné au château d''If. Après une évasion spectaculaire, il revient sous l''identité du Comte de Monte-Cristo pour se venger.',
 'Vengeance, Justice, Trahison, Amour, Richesse',
 'Les Trois Mousquetaires, La Reine Margot, Vingt ans après', 'fr'),

('OEU_002', 'CAT_roman',   'BIB_001', 'AUT_002',
 'Les Misérables', 'Victor Hugo', 1862, UNIX_TIMESTAMP(),
 'Jean Valjean, ancien bagnard, cherche à se racheter dans une France du XIXe siècle marquée par l''injustice sociale.',
 'Rédemption, Justice sociale, Amour, Pauvreté',
 'Notre-Dame de Paris, Les Contemplations, Hernani', 'fr'),

('OEU_003', 'CAT_theatre', 'BIB_001', 'AUT_003',
 'Phèdre', 'Jean Racine', 1677, UNIX_TIMESTAMP(),
 'Phèdre, épouse de Thésée, est consumée par une passion interdite pour son beau-fils Hippolyte.',
 'Passion, Culpabilité, Destin, Amour interdit',
 'Andromaque, Bérénice, Britannicus', 'fr'),

('OEU_004', 'CAT_poesie',  'BIB_001', 'AUT_004',
 'Les Fleurs du mal', 'Charles Baudelaire', 1857, UNIX_TIMESTAMP(),
 'Recueil de poèmes explorant la beauté, le péché, la mort et l''idéal.',
 'Beauté, Mort, Idéal, Spleen, Modernité',
 'Le Spleen de Paris, Les Paradis artificiels', 'fr');

-- QR Codes
INSERT INTO QR_CODE (ID_QR_CODE, OEUVRE_LITTTERAIRE, LIEN_URL, DATE_GENERATION, STATUT_QR_CODE) VALUES
('QR_001', 'OEU_001', 'http://localhost/oeuvre/public/?route=oeuvre/detail&id=OEU_001', UNIX_TIMESTAMP(), 'actif'),
('QR_002', 'OEU_002', 'http://localhost/oeuvre/public/?route=oeuvre/detail&id=OEU_002', UNIX_TIMESTAMP(), 'actif'),
('QR_003', 'OEU_003', 'http://localhost/oeuvre/public/?route=oeuvre/detail&id=OEU_003', UNIX_TIMESTAMP(), 'actif'),
('QR_004', 'OEU_004', 'http://localhost/oeuvre/public/?route=oeuvre/detail&id=OEU_004', UNIX_TIMESTAMP(), 'actif');

SET FOREIGN_KEY_CHECKS = 1;
