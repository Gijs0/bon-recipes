-- Beveiliging update 1: admin rol
USE kookboeken_db;

ALTER TABLE gebruikers ADD COLUMN IF NOT EXISTS is_admin TINYINT(1) NOT NULL DEFAULT 0;

-- Maak de eerste gebruiker (id=1) admin — pas dit aan naar jouw eigen gebruiker-id
UPDATE gebruikers SET is_admin = 1 WHERE id = 1;
