CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog;

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO articles (titre, contenu) VALUES
('Premier article', 'Contenu du premier article de demonstration.'),
('Deuxieme article', 'Contenu du deuxieme article avec plus de texte.'),
('PHP et MySQL', 'Decouvrez comment connecter PHP a MySQL avec PDO.');
