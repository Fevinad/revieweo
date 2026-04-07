-- Migration : ajout colonne image dans Critique
ALTER TABLE Critique ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL;
