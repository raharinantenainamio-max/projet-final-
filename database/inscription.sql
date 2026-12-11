CREATE DATABASE IF NOT EXISTS universite
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE universite;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS emplois_du_temps;
DROP TABLE IF EXISTS cours;
DROP TABLE IF EXISTS inscriptions;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS parcours;
DROP TABLE IF EXISTS departements;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin','secretaire') NOT NULL DEFAULT 'secretaire',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE departements (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    prefixe TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_departements_nom (nom),
    UNIQUE KEY uq_departements_code (code),
    UNIQUE KEY uq_departements_prefixe (prefixe),
    CONSTRAINT chk_departements_prefixe CHECK (prefixe BETWEEN 10 AND 99)
) ENGINE=InnoDB;

CREATE TABLE parcours (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    departement_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_parcours_departement_nom (departement_id, nom),
    UNIQUE KEY uq_parcours_id_departement (id, departement_id),
    CONSTRAINT fk_parcours_departement FOREIGN KEY (departement_id)
        REFERENCES departements(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE students (
    student_id INT UNSIGNED NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NULL,
    sexe ENUM('M','F') NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(20) NULL,
    departement_id INT UNSIGNED NOT NULL,
    parcours_id INT UNSIGNED NOT NULL,
    photo VARCHAR(100) NULL,
    statut ENUM('actif','archive') NOT NULL DEFAULT 'actif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id),
    UNIQUE KEY uq_students_email (email),
    UNIQUE KEY uq_students_id_departement (student_id, departement_id),
    KEY idx_students_departement (departement_id),
    KEY idx_students_parcours_departement (parcours_id, departement_id),
    KEY idx_students_search (nom, prenom),
    CONSTRAINT fk_students_departement FOREIGN KEY (departement_id)
        REFERENCES departements(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_students_parcours_departement FOREIGN KEY (parcours_id, departement_id)
        REFERENCES parcours(id, departement_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_students_matricule CHECK (student_id BETWEEN 10000 AND 99999)
) ENGINE=InnoDB;

CREATE TABLE inscriptions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    annee_academique CHAR(9) NOT NULL,
    type ENUM('inscription','reinscription') NOT NULL,
    statut ENUM('en_attente','validee','refusee') NOT NULL DEFAULT 'en_attente',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_inscriptions_etudiant_annee (student_id, annee_academique),
    KEY idx_inscriptions_annee (annee_academique),
    CONSTRAINT fk_inscriptions_student FOREIGN KEY (student_id)
        REFERENCES students(student_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE cours (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(120) NOT NULL,
    parcours_id INT UNSIGNED NOT NULL,
    enseignant VARCHAR(120) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cours_parcours_nom (parcours_id, nom),
    CONSTRAINT fk_cours_parcours FOREIGN KEY (parcours_id)
        REFERENCES parcours(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE emplois_du_temps (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cours_id INT UNSIGNED NOT NULL,
    annee_academique CHAR(9) NOT NULL,
    jour_semaine TINYINT UNSIGNED NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    salle VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_edt_annee_jour (annee_academique, jour_semaine),
    KEY idx_edt_cours (cours_id),
    CONSTRAINT chk_edt_jour CHECK (jour_semaine BETWEEN 1 AND 6),
    CONSTRAINT chk_edt_heures CHECK (heure_fin > heure_debut),
    CONSTRAINT fk_edt_cours FOREIGN KEY (cours_id)
        REFERENCES cours(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO users (id, nom, email, mot_de_passe, role) VALUES
(1, 'Administrateur', 'admin@gmail.com',
 '$2y$12$TpximQ4YvgZc07/oqsTOpekejBaunq2jMPxWcgg4FczkCu1Ri611G', 'admin'),
(2, 'Secrétaire', 'secretaire@inscription.local',
 '$2y$12$blQ07WHtw8t5pzYCl.ppzeKWvIYtiUaXNjymlxaHylunxRiYNfqwS', 'secretaire');

INSERT INTO departements (id, nom, code, prefixe) VALUES
(1, 'Informatique', 'INFO', 30),
(2, 'Théologie', 'THEO', 10),
(3, 'Gestion', 'GEST', 20),
(4, 'Communication', 'COMM', 40),
(5, 'Droit', 'DROIT', 50),
(6, 'Langue anglaise', 'ANGL', 60);

INSERT INTO parcours (id, nom, departement_id) VALUES
(1, 'Génie logiciel', 1),
(2, 'Réseaux et systèmes', 1),
(3, 'Théologie pastorale', 2),
(4, 'Études bibliques', 2),
(5, 'Gestion des entreprises', 3),
(6, 'Comptabilité et finance', 3),
(7, 'Communication institutionnelle', 4),
(8, 'Journalisme et médias', 4),
(9, 'Droit public', 5),
(10, 'Droit privé', 5),
(11, 'Anglais général', 6),
(12, 'Traduction anglaise', 6);

INSERT INTO students
(student_id, nom, prenom, date_naissance, sexe, email, telephone, departement_id, parcours_id, statut) VALUES
(30000, 'Rasoanaivo', 'Mialy', '2003-04-12', 'F', 'aline.mukendi@example.invalid', '+243810000001', 1, 1, 'actif'),
(30001, 'Randrianasolo', 'Tahina', '2002-11-03', 'M', 'patrick.ilunga@example.invalid', '+243810000002', 1, 2, 'actif'),
(30002, 'Rakotomalala', 'Fara', '2004-01-21', 'F', 'sarah.kabeya@example.invalid', '+243810000003', 1, 1, 'actif'),
(30003, 'Andriamihaja', 'Hery', '2003-08-15', 'M', 'david.mbuyi@example.invalid', '+243810000004', 1, 2, 'actif'),
(30004, 'Ravelonarivo', 'Soa', '2002-06-07', 'F', 'grace.tshibanda@example.invalid', '+243810000005', 1, 1, 'actif'),
(30005, 'Rakotoarisoa', 'Tovo', '2004-03-19', 'M', 'junior.kalala@example.invalid', '+243810000006', 1, 2, 'actif'),
(60000, 'Ramanantsoa', 'Aina', '2003-12-01', 'F', 'esther.banza@example.invalid', '+243810000007', 6, 11, 'actif'),
(50000, 'Randriamihaja', 'Feno', '2002-09-24', 'M', 'samuel.lukusa@example.invalid', '+243810000008', 5, 9, 'actif'),
(40000, 'Rasoazanany', 'Voahirana', '2004-05-30', 'F', 'mireille.kanku@example.invalid', '+243810000009', 4, 7, 'actif'),
(20000, 'Andrianina', 'Tojo', '2003-07-11', 'M', 'fabrice.ngoyi@example.invalid', '+243810000010', 3, 5, 'actif'),
(10000, 'Ravelomanantsoa', 'Njaka', '2002-02-14', 'M', 'jean.kalonda@example.invalid', '+243820000001', 2, 3, 'actif'),
(10001, 'Rasoanandrasana', 'Hanitra', '2003-10-09', 'F', 'deborah.mutombo@example.invalid', '+243820000002', 2, 4, 'actif'),
(10002, 'Andriantsiferana', 'Mamy', '2004-07-25', 'M', 'paul.kitenge@example.invalid', '+243820000003', 2, 3, 'actif'),
(10003, 'Rakotobe', 'Lalao', '2002-12-18', 'F', 'rachel.mwamba@example.invalid', '+243820000004', 2, 4, 'actif'),
(10004, 'Randriamahafaly', 'Tiana', '2003-05-06', 'M', 'joseph.lwamba@example.invalid', '+243820000005', 2, 3, 'actif'),
(10005, 'Razanakoto', 'Fanja', '2004-09-02', 'F', 'naomi.tumba@example.invalid', '+243820000006', 2, 4, 'actif'),
(60001, 'Ramananarivo', 'Koto', '2002-04-28', 'M', 'moise.kabasele@example.invalid', '+243820000007', 6, 12, 'actif'),
(50001, 'Andriambololona', 'Noro', '2003-01-16', 'F', 'deborah.mujinga@example.invalid', '+243820000008', 5, 10, 'actif'),
(40001, 'Raveloson', 'Solofo', '2004-11-20', 'M', 'emmanuel.beya@example.invalid', '+243820000009', 4, 8, 'actif'),
(20001, 'Randriantsoa', 'Voary', '2003-06-13', 'F', 'prisca.malu@example.invalid', '+243820000010', 3, 6, 'actif');

INSERT INTO inscriptions (student_id, annee_academique, type, statut) VALUES
(30000, '2025-2026', 'inscription', 'validee'),
(30001, '2025-2026', 'inscription', 'validee'),
(30002, '2025-2026', 'inscription', 'validee'),
(30003, '2025-2026', 'inscription', 'validee'),
(30004, '2025-2026', 'inscription', 'validee'),
(30005, '2025-2026', 'inscription', 'validee'),
(60000, '2025-2026', 'inscription', 'validee'),
(50000, '2025-2026', 'inscription', 'validee'),
(40000, '2025-2026', 'inscription', 'validee'),
(20000, '2025-2026', 'inscription', 'validee'),
(10000, '2025-2026', 'inscription', 'validee'),
(10001, '2025-2026', 'inscription', 'validee'),
(10002, '2025-2026', 'inscription', 'validee'),
(10003, '2025-2026', 'inscription', 'validee'),
(10004, '2025-2026', 'inscription', 'validee'),
(10005, '2025-2026', 'inscription', 'validee'),
(60001, '2025-2026', 'inscription', 'validee'),
(50001, '2025-2026', 'inscription', 'validee'),
(40001, '2025-2026', 'inscription', 'validee'),
(20001, '2025-2026', 'inscription', 'validee');
