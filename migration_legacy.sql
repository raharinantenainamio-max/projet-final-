-- Migration de base (schema legacy v1).
-- Exécuter une seule fois dans une base existante qui ne possède pas encore ces tables.
-- Pour une nouvelle installation, utiliser database/inscription.sql, qui contient le schéma final et les données de démo.
CREATE DATABASE IF NOT EXISTS gestion_inscriptions
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_inscriptions;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin','secretaire') NOT NULL DEFAULT 'secretaire',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS departements (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    prefixe TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_departements_nom (nom),
    UNIQUE KEY uq_departements_code (code),
    UNIQUE KEY uq_departements_prefixe (prefixe)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS parcours (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    departement_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_parcours_departement_nom (departement_id, nom),
    UNIQUE KEY uq_parcours_id_departement (id, departement_id),
    CONSTRAINT fk_parcours_departement FOREIGN KEY (departement_id)
        REFERENCES departements(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
    student_id INT UNSIGNED NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    sexe ENUM('M','F') NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(20) NULL,
    departement_id INT UNSIGNED NOT NULL,
    parcours_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (student_id),
    UNIQUE KEY uq_students_email (email),
    UNIQUE KEY uq_students_id_departement (student_id, departement_id),
    CONSTRAINT fk_students_departement FOREIGN KEY (departement_id)
        REFERENCES departements(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_students_parcours_departement FOREIGN KEY (parcours_id, departement_id)
        REFERENCES parcours(id, departement_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
