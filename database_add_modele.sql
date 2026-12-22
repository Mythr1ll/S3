-- Add MODELE_EXPERIMENTATION table
CREATE TABLE MODELE_EXPERIMENTATION (
    idModele SMALLINT AUTO_INCREMENT,
    nomModele VARCHAR(100) NOT NULL,
    descModele TEXT,
    statutDefaut VARCHAR(20) NOT NULL DEFAULT 'En cours',
    dateDebutDefaut DATETIME,
    dateFinDefaut DATETIME,
    PRIMARY KEY(idModele)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert some default templates
INSERT INTO MODELE_EXPERIMENTATION (nomModele, descModele, statutDefaut, dateDebutDefaut, dateFinDefaut) VALUES
('Étude de perception', 'Évaluation de la perception sensorielle (visuelle, auditive, etc.)', 'En cours', NULL, NULL),
('Étude cognitive', 'Mesure de performances sur tâches cognitives (mémoire, attention, raisonnement)', 'En cours', NULL, NULL),
('Étude comportementale', 'Observation et analyse de comportements dans un contexte contrôlé', 'En cours', NULL, NULL),
('Questionnaire / Enquête', 'Collecte de données via questionnaires ou entretiens', 'En cours', NULL, NULL),
('Test d\'interface / UX', 'Évaluation de l\'ergonomie et de l\'expérience utilisateur', 'En cours', NULL, NULL);