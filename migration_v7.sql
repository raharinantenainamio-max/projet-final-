ALTER TABLE emplois_du_temps
    ADD CONSTRAINT chk_edt_jour CHECK (jour_semaine BETWEEN 1 AND 6),
    ADD CONSTRAINT chk_edt_heures CHECK (heure_fin > heure_debut);
