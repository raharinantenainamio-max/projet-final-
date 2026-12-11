CREATE TABLE IF NOT EXISTS cours (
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

CREATE TABLE IF NOT EXISTS emplois_du_temps (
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
    CONSTRAINT fk_edt_cours FOREIGN KEY (cours_id)
        REFERENCES cours(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
