-- v2 : archivage et photos des étudiants.
-- À exécuter une seule fois après migration_legacy.sql.
USE gestion_inscriptions;
ALTER TABLE students
    ADD COLUMN photo VARCHAR(100) NULL AFTER parcours_id,
    ADD COLUMN statut ENUM('actif','archive') NOT NULL DEFAULT 'actif' AFTER photo,
    ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER statut;
