-- v4 : contraintes d'unicité et index de recherche.
-- À exécuter une seule fois après migration_v3.sql.
USE gestion_inscriptions;
ALTER TABLE inscriptions
    ADD UNIQUE KEY uq_inscriptions_etudiant_annee (student_id, annee_academique),
    ADD KEY idx_inscriptions_annee (annee_academique);
ALTER TABLE students
    ADD KEY idx_students_departement (departement_id),
    ADD KEY idx_students_parcours_departement (parcours_id, departement_id),
    ADD KEY idx_students_search (nom, prenom),
    ADD CONSTRAINT chk_students_matricule CHECK (student_id BETWEEN 10000 AND 99999);
ALTER TABLE departements
    ADD CONSTRAINT chk_departements_prefixe CHECK (prefixe BETWEEN 10 AND 99);
