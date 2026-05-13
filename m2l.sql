CREATE DATABASE IF NOT EXISTS m2l
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_general_ci;

USE m2l;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS bulletin;
DROP TABLE IF EXISTS contrat;
DROP TABLE IF EXISTS inscrit_a;
DROP TABLE IF EXISTS utilisateur;
DROP TABLE IF EXISTS formation;
DROP TABLE IF EXISTS club;
DROP TABLE IF EXISTS ligue;
DROP TABLE IF EXISTS commune;
DROP TABLE IF EXISTS departement;
DROP TABLE IF EXISTS fonction;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE departement (
  codeDepartement VARCHAR(2) NOT NULL,
  nomDepartement VARCHAR(40) NOT NULL,
  PRIMARY KEY (codeDepartement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commune (
  idCommune INT NOT NULL AUTO_INCREMENT,
  codePostal VARCHAR(5) NOT NULL,
  nomCommune VARCHAR(50) NOT NULL,
  codeDepartement VARCHAR(2) NOT NULL,
  PRIMARY KEY (idCommune),
  KEY fk_commune_departement (codeDepartement),
  CONSTRAINT fk_commune_departement
    FOREIGN KEY (codeDepartement) REFERENCES departement(codeDepartement)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ligue (
  idLigue INT NOT NULL AUTO_INCREMENT,
  nomLigue VARCHAR(50) NOT NULL,
  site VARCHAR(50) DEFAULT NULL,
  descriptif VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (idLigue)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE club (
  idClub INT NOT NULL AUTO_INCREMENT,
  nomClub VARCHAR(50) NOT NULL,
  adresseClub VARCHAR(50) DEFAULT NULL,
  idCommune INT DEFAULT NULL,
  idLigue INT NOT NULL,
  PRIMARY KEY (idClub),
  KEY fk_club_commune (idCommune),
  KEY fk_club_ligue (idLigue),
  CONSTRAINT fk_club_commune
    FOREIGN KEY (idCommune) REFERENCES commune(idCommune),
  CONSTRAINT fk_club_ligue
    FOREIGN KEY (idLigue) REFERENCES ligue(idLigue)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fonction (
  idFonct INT NOT NULL AUTO_INCREMENT,
  libelle VARCHAR(50) NOT NULL,
  PRIMARY KEY (idFonct)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateur (
  idUtilisateur INT NOT NULL AUTO_INCREMENT,
  nom VARCHAR(25) NOT NULL,
  prenom VARCHAR(25) NOT NULL,
  login VARCHAR(25) NOT NULL,
  mdp VARCHAR(50) NOT NULL,
  typeUtilisateur VARCHAR(50) NOT NULL,
  idLigue INT DEFAULT NULL,
  idClub INT DEFAULT NULL,
  idFonct INT DEFAULT NULL,
  PRIMARY KEY (idUtilisateur),
  UNIQUE KEY uk_utilisateur_login (login),
  KEY fk_utilisateur_ligue (idLigue),
  KEY fk_utilisateur_club (idClub),
  KEY fk_utilisateur_fonction (idFonct),
  CONSTRAINT fk_utilisateur_ligue
    FOREIGN KEY (idLigue) REFERENCES ligue(idLigue)
    ON DELETE SET NULL,
  CONSTRAINT fk_utilisateur_club
    FOREIGN KEY (idClub) REFERENCES club(idClub)
    ON DELETE SET NULL,
  CONSTRAINT fk_utilisateur_fonction
    FOREIGN KEY (idFonct) REFERENCES fonction(idFonct)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE formation (
  idFormation INT NOT NULL AUTO_INCREMENT,
  intitule VARCHAR(50) NOT NULL,
  descriptif VARCHAR(255) DEFAULT NULL,
  duree DECIMAL(10,2) NOT NULL,
  dateOuvertInscriptions DATE NOT NULL,
  dateClotureInscriptions DATE NOT NULL,
  effectifMax INT NOT NULL,
  effectifActuel INT NOT NULL DEFAULT 0,
  PRIMARY KEY (idFormation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE inscrit_a (
  idUtilisateur INT NOT NULL,
  idFormation INT NOT NULL,
  idUser INT NOT NULL,
  idForma INT NOT NULL,
  etat VARCHAR(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (idUtilisateur, idFormation),
  KEY fk_inscrit_formation (idFormation),
  CONSTRAINT fk_inscrit_utilisateur
    FOREIGN KEY (idUtilisateur) REFERENCES utilisateur(idUtilisateur)
    ON DELETE CASCADE,
  CONSTRAINT fk_inscrit_formation
    FOREIGN KEY (idFormation) REFERENCES formation(idFormation)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contrat (
  idContrat VARCHAR(5) NOT NULL,
  dateDebut DATE NOT NULL,
  dateFin DATE DEFAULT NULL,
  typeContrat VARCHAR(25) NOT NULL,
  nbHeures DECIMAL(10,2) NOT NULL,
  idUtilisateur INT NOT NULL,
  PRIMARY KEY (idContrat),
  KEY fk_contrat_utilisateur (idUtilisateur),
  CONSTRAINT fk_contrat_utilisateur
    FOREIGN KEY (idUtilisateur) REFERENCES utilisateur(idUtilisateur)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bulletin (
  idBulletin VARCHAR(5) NOT NULL,
  mois VARCHAR(9) NOT NULL,
  annee SMALLINT NOT NULL,
  bulletinPDF VARCHAR(50) DEFAULT NULL,
  idContrat VARCHAR(5) NOT NULL,
  PRIMARY KEY (idBulletin),
  KEY fk_bulletin_contrat (idContrat),
  CONSTRAINT fk_bulletin_contrat
    FOREIGN KEY (idContrat) REFERENCES contrat(idContrat)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO departement (codeDepartement, nomDepartement) VALUES
('54', 'Meurthe-et-Moselle'),
('55', 'Meuse'),
('57', 'Moselle'),
('88', 'Vosges');

INSERT INTO commune (idCommune, codePostal, nomCommune, codeDepartement) VALUES
(1, '54000', 'Nancy', '54'),
(2, '57000', 'Metz', '57'),
(3, '88000', 'Epinal', '88');

INSERT INTO ligue (idLigue, nomLigue, site, descriptif) VALUES
(1, 'Ligue Lorraine de Football', 'https://lgef.fff.fr', 'Football regional'),
(2, 'Ligue Lorraine de Tennis', 'https://www.fft.fr', 'Tennis regional'),
(3, 'Ligue Lorraine de Basketball', 'https://www.ffbb.com', 'Basketball regional'),
(4, 'Ligue Lorraine de Handball', 'https://www.ffhandball.fr', 'Handball regional');

INSERT INTO club (idClub, nomClub, adresseClub, idCommune, idLigue) VALUES
(1, 'AS Nancy Lorraine', '90 boulevard Jean Jaures', 1, 1),
(2, 'FC Metz', '3 allee Saint-Symphorien', 2, 1),
(3, 'Tennis Club Nancy', '12 rue du Tennis', 1, 2),
(4, 'Basket Club Epinal', '5 rue des Sports', 3, 3);

INSERT INTO fonction (idFonct, libelle) VALUES
(1, 'Secretaire'),
(2, 'Responsable RH'),
(3, 'Responsable formations'),
(4, 'Salarie');

INSERT INTO utilisateur
(idUtilisateur, nom, prenom, login, mdp, typeUtilisateur, idLigue, idClub, idFonct)
VALUES
(1, 'Durand', 'Alice', 'secretaire', MD5('secretaire'), 'Secretaire', NULL, NULL, 1),
(2, 'Martin', 'Paul', 'rh', MD5('rh'), 'ResponsableRH', NULL, NULL, 2),
(3, 'Bernard', 'Lea', 'formation', MD5('formation'), 'ResponsableFormations', NULL, NULL, 3),
(4, 'Petit', 'Hugo', 'salarie', MD5('salarie'), 'Salarie', 1, 1, 4);

INSERT INTO formation
(idFormation, intitule, descriptif, duree, dateOuvertInscriptions, dateClotureInscriptions, effectifMax, effectifActuel)
VALUES
(1, 'HTML CSS', 'Bases du developpement web', 14.00, '2026-01-01', '2026-12-31', 20, 0),
(2, 'PHP MySQL', 'Developper une application PHP', 21.00, '2026-01-01', '2026-12-31', 15, 0);

INSERT INTO contrat
(idContrat, dateDebut, dateFin, typeContrat, nbHeures, idUtilisateur)
VALUES
('C001', '2026-01-01', NULL, 'CDI', 35.00, 4);

INSERT INTO bulletin
(idBulletin, mois, annee, bulletinPDF, idContrat)
VALUES
('B001', 'janvier', 2026, 'bulletin-janvier.pdf', 'C001');
