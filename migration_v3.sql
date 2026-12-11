-- v3 : historique d'inscription et de réinscription par année académique.
-- À exécuter une seule fois après migration_v2.sql.
USE gestion_inscriptions;
CREATE TABLE inscriptions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    annee_academique CHAR(9) NOT NULL,
    type ENUM('inscription','reinscription') NOT NULL,
    statut ENUM('en_attente','validee','refusee') NOT NULL DEFAULT 'en_attente',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_inscriptions_student FOREIGN KEY (student_id)
        REFERENCES students(student_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
